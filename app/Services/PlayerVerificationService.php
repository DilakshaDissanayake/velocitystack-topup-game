<?php

namespace App\Services;

use App\Contracts\PlayerVerificationProvider;
use App\Models\Game;
use App\Services\Verification\DigiflazzVerificationProvider;
use App\Services\Verification\MockVerificationProvider;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class PlayerVerificationService
{
    public function verify(Game $game, string $playerId, ?string $server = null): array
    {
        $result = $this->provider()->verify($game, trim($playerId), $server);

        if (! ($result['valid'] ?? false)) {
            return $result;
        }

        $token = Str::random(40);

        Session::put($this->sessionKey($game->slug), [
            'player_id' => $result['player_id'],
            'player_name' => $result['player_name'] ?? null,
            'region' => $result['region'] ?? ($server ?: 'Global'),
            'server' => $server,
            'token' => $token,
            'verified_at' => now()->toIso8601String(),
        ]);

        return array_merge($result, [
            'token' => $token,
            'expires_in' => config('topup.verification.ttl_minutes') * 60,
        ]);
    }

    public function current(string $gameSlug): ?array
    {
        $data = Session::get($this->sessionKey($gameSlug));

        if (! is_array($data)) {
            return null;
        }

        $verifiedAt = data_get($data, 'verified_at');

        if (! $verifiedAt || now()->diffInMinutes($verifiedAt) > config('topup.verification.ttl_minutes')) {
            Session::forget($this->sessionKey($gameSlug));

            return null;
        }

        return $data;
    }

    public function assertVerified(string $gameSlug, string $playerId, ?string $token = null): array
    {
        $verification = $this->current($gameSlug);

        if (! $verification) {
            abort(422, 'Please verify your game account before checkout.');
        }

        if ($verification['player_id'] !== trim($playerId)) {
            abort(422, 'Verified player ID does not match the submitted ID.');
        }

        if ($token && $verification['token'] !== $token) {
            abort(422, 'Verification expired. Verify your account again.');
        }

        return $verification;
    }

    public function clear(string $gameSlug): void
    {
        Session::forget($this->sessionKey($gameSlug));
    }

    private function provider(): PlayerVerificationProvider
    {
        return match (config('topup.verification.driver')) {
            'digiflazz' => app(DigiflazzVerificationProvider::class),
            default => app(MockVerificationProvider::class),
        };
    }

    private function sessionKey(string $gameSlug): string
    {
        return "player_verifications.$gameSlug";
    }
}
