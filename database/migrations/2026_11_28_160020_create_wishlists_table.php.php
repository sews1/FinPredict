<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up() {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('estimated_price', 15, 2);
            $table->enum('priority', ['high', 'medium', 'low'])->default('medium');
            $table->enum('need_level', ['need', 'want'])->default('want');
            $table->date('target_date')->nullable();
            $table->enum('status', ['pending', 'purchased', 'cancelled'])->default('pending');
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
