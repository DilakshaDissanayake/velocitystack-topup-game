<?php

namespace App\Services\Verification;

use App\Contracts\PlayerVerificationProvider;
use App\Models\Game;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DigiflazzVerificationProvider implements PlayerVerificationProvider
{
    public function verify(Game $game, string $playerId, ?string $server = null): array
    {
        $config = config('topup.verification.providers.digiflazz');

        if (empty($config['username']) || empty($config['api_key'])) {
            return [
                'valid' => false,
                'message' => 'Verification provider is not configured yet.',
            ];
        }

        try {
            $response = Http::timeout(15)
                ->post(rtrim($config['base_url'], '/').'/validate', [
                    'username' => $config['username'],
                    'buyer_sku_code' => $this->skuForGame($game->slug),
                    'customer_no' => $playerId,
                    'ref_id' => 'verify-'.now()->timestamp,
                    'sign' => md5($config['username'].$config['api_key'].'verify-'.now()->timestamp),
                ]);

            if (! $response->successful()) {
                return [
                    'valid' => false,
                    'message' => 'Could not reach verification service. Try again shortly.',
                ];
            }

            $payload = $response->json();
            $valid = (bool) data_get($payload, 'data.status', false);

            if (! $valid) {
                return [
                    'valid' => false,
                    'message' => data_get($payload, 'data.message', 'Player ID not found for this game.'),
                ];
            }

            return [
                'valid' => true,
                'player_id' => $playerId,
                'player_name' => data_get($payload, 'data.customer_name', $playerId),
                'region' => $server ?: data_get($payload, 'data.region', 'Global'),
                'message' => 'Account verified successfully.',
            ];
        } catch (\Throwable $exception) {
            Log::warning('Digiflazz verification failed', ['error' => $exception->getMessage()]);

            return [
                'valid' => false,
                'message' => 'Verification timed out. Please try again.',
            ];
        }
    }

    private function skuForGame(string $slug): string
    {
        return match ($slug) {
            'free-fire' => 'ff-verify',
            'mobile-legends' => 'ml-verify',
            'pubg-mobile' => 'pubg-verify',
            default => $slug.'-verify',
        };
    }
}
