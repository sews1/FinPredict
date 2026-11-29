<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const DEFAULT_CATEGORIES = [
        'income' => ['Gaji', 'Bonus', 'Investasi', 'Hadiah', 'Lainnya'],
        'expense' => [
            'Makanan & Minuman',
            'Transportasi',
            'Tagihan',
            'Belanja',
            'Kesehatan',
            'Pendidikan',
            'Hiburan',
            'Tabungan/Investasi',
            'Target Keuangan',
            'Cicilan & Utang',
            'Lainnya',
        ],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $timestamp = now();

        DB::table('users')->orderBy('id')->chunkById(100, function (Collection $users) use ($timestamp): void {
            foreach ($users as $user) {
                $existingCategories = [];

                foreach (DB::table('categories')->where('user_id', $user->id)->get(['name', 'type']) as $category) {
                    $existingCategories[$category->type."\0".$category->name] = true;
                }

                $categoriesToInsert = [];

                foreach (self::DEFAULT_CATEGORIES as $type => $names) {
                    foreach ($names as $name) {
                        if (isset($existingCategories[$type."\0".$name])) {
                            continue;
                        }

                        $categoriesToInsert[] = [
                            'user_id' => $user->id,
                            'name' => $name,
                            'type' => $type,
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ];
                    }
                }

                if ($categoriesToInsert !== []) {
                    DB::table('categories')->insert($categoriesToInsert);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     * Default categories may be referenced by transactions, so rollback intentionally preserves them.
     */
    public function down(): void {}
};
