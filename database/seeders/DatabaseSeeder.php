<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil seeder data master di sini
        $this->call([
            MasterDataSeeder::class,
        ]);
    }
}