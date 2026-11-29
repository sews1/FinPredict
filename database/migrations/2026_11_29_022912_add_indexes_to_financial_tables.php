<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->index('date'); // Mempercepat filter laporan berdasarkan tanggal
            $table->index('transaction_type_id');
        });

        Schema::table('accounts', function (Blueprint $table) {
            $table->index('is_active');
        });
        
        Schema::table('debts', function (Blueprint $table) {
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['date']);
            $table->dropIndex(['transaction_type_id']);
        });
        Schema::table('accounts', function (Blueprint $table) {
            $table->dropIndex(['is_active']);
        });
        Schema::table('debts', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });
    }
};