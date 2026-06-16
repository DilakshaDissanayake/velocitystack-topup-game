<?php

namespace App\Services\Verification;

use App\Contracts\PlayerVerificationProvider;
use App\Models\Game;
use Illuminate\Support\Str;

class MockVerificationProvider implements PlayerVerificationProvider
{
    public function verify(Game $game, string $playerId, ?string $server = null): array
    {
        $playerId = trim($playerId);

        if (! preg_match('/^[0-9A-Za-z._-]{4,32}$/', $playerId)) {
            return [
                'valid' => false,
                'message' => 'Player ID format looks incorrect. Check every digit and try again.',
            ];
        }

        if (Str::lower($playerId) === 'invalid') {
            return [
                'valid' => false,
                'message' => 'This player ID was not found. Double-check and try again.',
            ];
        }

        return [
            'valid' => true,
            'player_id' => $playerId,
            'player_name' => 'Player_'.substr(hash('crc32b', $playerId.$game->slug), 0, 6),
            'region' => $server ?: 'Global',
            'message' => 'Account verified. You can now choose a package.',
        ];
    }
}
