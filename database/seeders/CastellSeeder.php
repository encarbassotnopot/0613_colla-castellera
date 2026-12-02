<?php

namespace Database\Seeders;

use App\Models\Castell;
use Illuminate\Database\Seeder;

class CastellSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Castell::factory(20)->create();
    }
}
