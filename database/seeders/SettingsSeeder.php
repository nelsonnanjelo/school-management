
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'school_name',    'value' => 'Tumaini Junior School'],
            ['key' => 'school_email',   'value' => ''],
            ['key' => 'school_phone',   'value' => ''],
            ['key' => 'school_address', 'value' => ''],
            ['key' => 'school_logo',    'value' => 'logo.png'],
            ['key' => 'currency',       'value' => 'KES'],
            ['key' => 'timezone',       'value' => 'Africa/Nairobi'],
            ['key' => 'session_year',   'value' => '2026'],
            ['key' => 'school_tagline', 'value' => 'Empowering Learners for a Brighter Future'],
            ['key' => 'fine_per_day',   'value' => '5'],
        ];

        foreach ($settings as $setting) {
            Setting::firstOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }

        echo "Kenyan school settings created!\n";
    }
}
