<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            'about' => [
                'title' => 'About GemTopUp',
                'body' => 'GemTopUp is a Sri Lanka focused game recharge storefront for fast LKR checkouts, clear order tracking, and operator-friendly manual fulfillment until direct provider APIs are connected.',
            ],
            'contact' => [
                'title' => 'Contact',
                'body' => 'Need help with an order? Send the order ID, game name, player ID, and payment reference through WhatsApp or email. Admin support can verify and complete pending orders.',
            ],
            'faq' => [
                'title' => 'FAQ',
                'body' => 'Most paid orders are delivered within minutes. If a provider is slow or an ID is incorrect, the order stays visible on the status page until an admin resolves it.',
            ],
        ];

        foreach ($pages as $slug => $page) {
            Page::updateOrCreate(['slug' => $slug], $page + ['is_active' => true]);
        }
    }
}
