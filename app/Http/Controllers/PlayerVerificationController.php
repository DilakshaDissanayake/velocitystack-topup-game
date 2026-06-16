<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Services\PlayerVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlayerVerificationController extends Controller
{
    public function verify(Request $request, string $slug, PlayerVerificationService $verification): JsonResponse
    {
        $game = Game::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'player_id' => ['required', 'string', 'min:4', 'max:32'],
            'server' => ['nullable', 'string', 'max:32'],
        ]);

        $result = $verification->verify(
            $game,
            $validated['player_id'],
            $validated['server'] ?? null
        );

        $status = ($result['valid'] ?? false) ? 200 : 422;

        return response()->json($result, $status);
    }

    public function clear(string $slug, PlayerVerificationService $verification): JsonResponse
    {
        Game::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $verification->clear($slug);

        return response()->json(['cleared' => true]);
    }
}
