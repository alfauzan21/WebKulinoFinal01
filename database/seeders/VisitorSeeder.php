<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Visitor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class VisitorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing for clean test
        // Visitor::truncate(); // Optional, maybe keep if appending

        $devices = ['mobile', 'desktop', 'tablet'];
        $browsers = ['Chrome', 'Firefox', 'Safari', 'Edge'];
        $countries = ['Indonesia', 'USA', 'Singapore', 'Malaysia', 'Japan', 'Unknown'];
        $cities = ['Jakarta', 'Surabaya', 'New York', 'Singapore', 'Kuala Lumpur', 'Tokyo'];

        $data = [];

        // Generate data for the last 30 days
        for ($i = 0; $i < 50; $i++) {
            $date = Carbon::now()->subDays(rand(0, 30))->setTime(rand(0, 23), rand(0, 59));

            $data[] = [
                'ip_address' => '192.168.1.' . rand(1, 255),
                'city' => $cities[array_rand($cities)],
                'country' => $countries[array_rand($countries)],
                'device_type' => $devices[array_rand($devices)],
                'browser' => $browsers[array_rand($browsers)],
                'user_agent' => 'Mozilla/5.0 (Dummy)',
                'visited_at' => $date,
                'created_at' => $date,
                'updated_at' => $date,
            ];
        }

        Visitor::insert($data);
    }
}
