<?php

namespace App\Contracts;

use App\Models\Game;

interface PlayerVerificationProvider
{
    public function verify(Game $game, string $playerId, ?string $server = null): array;
}
