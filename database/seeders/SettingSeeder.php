<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            ['key' => 'app_name', 'value' => 'MariMatcha', 'type' => 'string', 'group' => 'general'],
            ['key' => 'company_email', 'value' => 'hello@marimatcha.com', 'type' => 'string', 'group' => 'contact'],
            ['key' => 'company_phone', 'value' => '+81 3-1234-5678', 'type' => 'string', 'group' => 'contact'],
            ['key' => 'tax_rate', 'value' => '8', 'type' => 'double', 'group' => 'financial'],
            ['key' => 'shipping_fee', 'value' => '5.50', 'type' => 'double', 'group' => 'financial'],
            ['key' => 'ritual_progress_date', 'value' => '2026-10-12', 'type' => 'string', 'group' => 'demo'],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
