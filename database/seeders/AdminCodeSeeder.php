<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdminCode;

class AdminCodeSeeder extends Seeder
{
    public function run()
    {
        AdminCode::create([
            'code' => '010126',
            'is_active' => true,
        ]);
    }
}
