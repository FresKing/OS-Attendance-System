<?php

namespace Database\Seeders;

use App\Models\Site;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        Site::updateOrCreate(
            ['name' => 'Site Surabaya'],
            ['address' => 'Jl. Rungkut Industri Raya No. 12, Surabaya, Jawa Timur', 'is_active' => true]
        );

        Site::updateOrCreate(
            ['name' => 'Site Sidoarjo'],
            ['address' => 'Jl. Raya Gedangan No. 45, Sidoarjo, Jawa Timur', 'is_active' => true]
        );
    }
}
