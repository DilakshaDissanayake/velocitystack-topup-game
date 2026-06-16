<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameProduct;
use App\Models\Order;
use App\Models\Page;
use App\Models\Setting;
use App\Services\PayHereService;
use App\Services\PlayerVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        private PlayerVerificationService $verification,
        private PayHereService $payHere,
    ) {}

    public function home(): View
    {
        $games = Game::query()
            ->where('is_active', true)
            ->with(['products' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        return view('pages.home', [
            'games' => $games,
            'leaders' => $this->leaders(),
            'stats' => $this->stats($games->count()),
        ]);
    }

    public function game(string $slug): View
    {
        $game = Game::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with(['products' => fn ($query) => $query->where('is_active', true)])
            ->firstOrFail();

        return view('pages.game', [
            'game' => $game,
            'verification' => $this->verification->current($slug),
        ]);
    }

    public function order(string $game, string $product): View|RedirectResponse
    {
        $selectedGame = Game::query()->where('slug', $game)->where('is_active', true)->firstOrFail();
        $selectedProduct = GameProduct::query()
            ->whereBelongsTo($selectedGame)
            ->where('sku', $product)
            ->where('is_active', true)
            ->firstOrFail();

        $verification = $this->verification->current($game);

        if (! $verification) {
            return redirect()
                ->route('games.show', $game)
                ->with('warning', 'Verify your game account first, then choose a package.');
        }

        return view('pages.order', [
            'game' => $selectedGame,
            'product' => $selectedProduct,
            'verification' => $verification,
        ]);
    }

    public function storeOrder(Request $request, string $game, string $product): RedirectResponse
    {
        $selectedGame = Game::query()->where('slug', $game)->where('is_active', true)->firstOrFail();
        $selectedProduct = GameProduct::query()
            ->whereBelongsTo($selectedGame)
            ->where('sku', $product)
            ->where('is_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'player_id' => ['required', 'string', 'min:4', 'max:32'],
            'verification_token' => ['required', 'string'],
            'server' => ['nullable', 'string', 'max:32'],
            'customer_phone' => ['required', 'string', 'min:8', 'max:20'],
            'payment_method' => ['required', 'in:payhere,wallet,usdt'],
        ]);

        $verified = $this->verification->current($game);

        if (! $verified
            || $verified['player_id'] !== trim($validated['player_id'])
            || $verified['token'] !== $validated['verification_token']) {
            return back()
                ->withErrors(['player_id' => 'Verification expired. Please verify your account again.'])
                ->withInput();
        }

        $order = Order::create([
            'order_number' => $this->nextOrderNumber(),
            'game_id' => $selectedGame->id,
            'game_product_id' => $selectedProduct->id,
            'player_id' => $verified['player_id'],
            'player_name' => $verified['player_name'] ?? null,
            'verification_token' => $verified['token'],
            'server' => $validated['server'] ?: ($verified['region'] ?? 'Global'),
            'customer_phone' => $validated['customer_phone'],
            'payment_method' => $validated['payment_method'],
            'amount_lkr' => $selectedProduct->price_lkr,
            'status' => 'pending_payment',
        ]);

        if ($validated['payment_method'] === 'payhere') {
            if ($this->payHere->isConfigured()) {
                return redirect()->route('payments.checkout', $order->order_number);
            }

            return redirect()
                ->route('orders.status', $order->order_number)
                ->with('warning', 'PayHere is not configured. Use demo payment to test delivery.');
        }

        return redirect()
            ->route('orders.status', $order->order_number)
            ->with('warning', 'Wallet and USDT checkout will be enabled after user accounts are added.');
    }

    public function status(string $id): View
    {
        $order = Order::query()
            ->where('order_number', $id)
            ->with(['game', 'product'])
            ->firstOrFail();

        return view('pages.status', [
            'order' => $order,
            'payHereConfigured' => $this->payHere->isConfigured(),
        ]);
    }

    public function statusJson(string $id): JsonResponse
    {
        $order = Order::query()
            ->where('order_number', $id)
            ->with(['game', 'product'])
            ->firstOrFail();

        return response()->json([
            'order_number' => $order->order_number,
            'status' => $order->status,
            'status_label' => $order->status_label,
            'progress_step' => $order->progress_step,
            'paid_at' => optional($order->paid_at)?->toIso8601String(),
            'fulfilled_at' => optional($order->fulfilled_at)?->toIso8601String(),
            'failure_reason' => $order->failure_reason,
            'payment_ref' => $order->payment_ref,
        ]);
    }

    public function wallet(): View
    {
        $amounts = collect(explode(',', Setting::valueFor('wallet_amounts_lkr', '')))
            ->map(fn ($amount) => (int) trim($amount))
            ->filter()
            ->values();

        return view('pages.wallet', compact('amounts'));
    }

    public function leaderboard(): View
    {
        return view('pages.leaderboard', ['leaders' => $this->leaders()]);
    }

    public function about(): View
    {
        return $this->staticPage('about');
    }

    public function contact(): View
    {
        return $this->staticPage('contact');
    }

    public function faq(): View
    {
        return $this->staticPage('faq');
    }

    private function staticPage(string $slug): View
    {
        $page = Page::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('pages.static', [
            'title' => $page->title,
            'body' => $page->body,
        ]);
    }

    private function stats(int $gameCount): array
    {
        $completedOrders = Order::query()->where('status', 'completed')->count();
        $totalOrders = Order::query()->count();

        return [
            ['label' => 'Orders delivered', 'value' => number_format($completedOrders)],
            ['label' => 'Orders created', 'value' => number_format($totalOrders)],
            ['label' => 'Games supported', 'value' => number_format($gameCount)],
            ['label' => 'Active products', 'value' => number_format(GameProduct::query()->where('is_active', true)->count())],
        ];
    }

    private function leaders(): array
    {
        return Order::query()
            ->select('player_id', DB::raw('COUNT(*) as orders'), DB::raw('MAX(game_id) as game_id'))
            ->where('status', 'completed')
            ->groupBy('player_id')
            ->orderByDesc('orders')
            ->limit(10)
            ->get()
            ->map(function ($leader) {
                return [
                    'name' => $leader->player_id,
                    'orders' => $leader->orders,
                    'game' => Game::query()->whereKey($leader->game_id)->value('name') ?? 'Mixed games',
                ];
            })
            ->all();
    }

    private function nextOrderNumber(): string
    {
        do {
            $number = 'GTU'.now()->format('His').random_int(100, 999);
        } while (Order::query()->where('order_number', $number)->exists());

        return $number;
    }
}
