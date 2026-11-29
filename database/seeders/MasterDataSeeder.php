<?php

namespace Database\Seeders;

use App\Models\AccountType;
use App\Models\TransactionType;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $accountTypes = [
            ['name' => 'Rekening Utama', 'description' => 'Untuk menerima gaji'],
            ['name' => 'Rekening Transaksi', 'description' => 'Untuk pengeluaran harian'],
            ['name' => 'Tabungan', 'description' => 'Untuk menyimpan dana'],
            ['name' => 'Dana Darurat', 'description' => 'Dana darurat'],
        ];

        foreach ($accountTypes as $accountType) {
            AccountType::firstOrCreate(
                ['name' => $accountType['name']],
                ['description' => $accountType['description']],
            );
        }

        $transactionTypes = [
            ['name' => 'Pemasukan', 'code' => 'income'],
            ['name' => 'Pengeluaran', 'code' => 'expense'],
            ['name' => 'Transfer', 'code' => 'transfer'],
        ];

        foreach ($transactionTypes as $transactionType) {
            TransactionType::firstOrCreate(
                ['code' => $transactionType['code']],
                ['name' => $transactionType['name']],
            );
        }
    }
}
