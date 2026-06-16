<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'GemTopUp',
            'site_tagline' => 'LKR first checkout, manual fulfillment ready, PayHere integration prepared.',
            'whatsapp_number' => '94700000000',
            'wallet_amounts_lkr' => '500,1000,2500,5000',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
