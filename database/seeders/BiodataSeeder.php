<?php

namespace Database\Seeders;

use Database\Factories\BiodatafactoryFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BiodataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BiodatafactoryFactory::new()
        ->count(20)
        ->create();
    }

}
