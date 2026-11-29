<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterDataSeeder extends Seeder {
    public function run() {
        // 1. Account Types
        DB::table('account_types')->insert([
            ['name' => 'Rekening Utama', 'description' => 'Untuk menerima gaji', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rekening Transaksi', 'description' => 'Untuk pengeluaran harian', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tabungan', 'description' => 'Untuk menyimpan dana', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dana Darurat', 'description' => 'Dana darurat', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Transaction Types
        DB::table('transaction_types')->insert([
            ['name' => 'Pemasukan', 'code' => 'income', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pengeluaran', 'code' => 'expense', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Transfer', 'code' => 'transfer', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}