<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'name' => 'Free Fire',
                'slug' => 'free-fire',
                'accent_color' => '#f97316',
                'description' => 'Instant diamonds for battle pass, bundles, and elite upgrades.',
                'image_url' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=900&q=80',
                'required_fields' => 'Player ID only',
                'products' => [
                    ['sku' => 'ff-100', 'name' => '100 Diamonds', 'amount_label' => '100 + bonus', 'price_lkr' => 390, 'cost_lkr' => 330],
                    ['sku' => 'ff-310', 'name' => '310 Diamonds', 'amount_label' => '310 + bonus', 'price_lkr' => 1100, 'cost_lkr' => 970],
                    ['sku' => 'ff-520', 'name' => '520 Diamonds', 'amount_label' => '520 + bonus', 'price_lkr' => 1750, 'cost_lkr' => 1540],
                    ['sku' => 'ff-weekly', 'name' => 'Weekly Membership', 'amount_label' => '7 days', 'price_lkr' => 720, 'cost_lkr' => 620],
                ],
            ],
            [
                'name' => 'Mobile Legends',
                'slug' => 'mobile-legends',
                'accent_color' => '#06b6d4',
                'description' => 'Diamond packs with UID and server-zone verification.',
                'image_url' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=900&q=80',
                'required_fields' => 'User ID + Zone ID',
                'products' => [
                    ['sku' => 'ml-86', 'name' => '86 Diamonds', 'amount_label' => '78 + 8', 'price_lkr' => 560, 'cost_lkr' => 490],
                    ['sku' => 'ml-172', 'name' => '172 Diamonds', 'amount_label' => '156 + 16', 'price_lkr' => 1090, 'cost_lkr' => 960],
                    ['sku' => 'ml-257', 'name' => '257 Diamonds', 'amount_label' => '234 + 23', 'price_lkr' => 1590, 'cost_lkr' => 1410],
                    ['sku' => 'ml-pass', 'name' => 'Weekly Diamond Pass', 'amount_label' => 'Weekly', 'price_lkr' => 640, 'cost_lkr' => 560],
                ],
            ],
            [
                'name' => 'PUBG Mobile',
                'slug' => 'pubg-mobile',
                'accent_color' => '#22c55e',
                'description' => 'UC packages for crates, royale pass, and shop purchases.',
                'image_url' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=900&q=80',
                'required_fields' => 'Character ID',
                'products' => [
                    ['sku' => 'pubg-60', 'name' => '60 UC', 'amount_label' => '60 UC', 'price_lkr' => 420, 'cost_lkr' => 360],
                    ['sku' => 'pubg-325', 'name' => '325 UC', 'amount_label' => '300 + 25', 'price_lkr' => 2050, 'cost_lkr' => 1840],
                    ['sku' => 'pubg-660', 'name' => '660 UC', 'amount_label' => '600 + 60', 'price_lkr' => 4050, 'cost_lkr' => 3700],
                    ['sku' => 'pubg-rp', 'name' => 'Royale Pass Pack', 'amount_label' => 'Season pack', 'price_lkr' => 2900, 'cost_lkr' => 2600],
                ],
            ],
            [
                'name' => 'Roblox',
                'slug' => 'roblox',
                'accent_color' => '#a855f7',
                'description' => 'Robux and gift-card style wallet packs for creators and players.',
                'image_url' => 'https://images.unsplash.com/photo-1600861195091-690c92f1d2cc?auto=format&fit=crop&w=900&q=80',
                'required_fields' => 'Username',
                'products' => [
                    ['sku' => 'rbx-400', 'name' => '400 Robux', 'amount_label' => '400 Robux', 'price_lkr' => 1850, 'cost_lkr' => 1650],
                    ['sku' => 'rbx-800', 'name' => '800 Robux', 'amount_label' => '800 Robux', 'price_lkr' => 3550, 'cost_lkr' => 3220],
                    ['sku' => 'rbx-1700', 'name' => '1,700 Robux', 'amount_label' => '1,700 Robux', 'price_lkr' => 7150, 'cost_lkr' => 6600],
                    ['sku' => 'rbx-premium', 'name' => 'Premium Pack', 'amount_label' => 'Monthly', 'price_lkr' => 2250, 'cost_lkr' => 2020],
                ],
            ],
        ];

        foreach ($games as $index => $gameData) {
            $products = $gameData['products'];
            unset($gameData['products']);

            $game = Game::updateOrCreate(
                ['slug' => $gameData['slug']],
                $gameData + ['sort_order' => $index + 1, 'is_active' => true]
            );

            foreach ($products as $productIndex => $product) {
                $game->products()->updateOrCreate(
                    ['sku' => $product['sku']],
                    $product + ['sort_order' => $productIndex + 1, 'is_active' => true]
                );
            }
        }
    }
}
