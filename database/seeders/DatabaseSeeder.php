<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Sensor\Database\Seeders\SensorDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SensorDatabaseSeeder::class,
        ]);
    }
}
