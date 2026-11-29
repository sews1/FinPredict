<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up() {
        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('initial_amount', 15, 2);
            $table->decimal('remaining_amount', 15, 2);
            $table->date('start_date');
            $table->date('due_date');
            $table->decimal('monthly_installment', 15, 2);
            $table->decimal('interest_rate', 5, 2)->default(0); // Persentase bunga
            $table->enum('status', ['active', 'paid'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
