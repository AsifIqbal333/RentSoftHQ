<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->foreignId('owner_id')->constrained('users', 'id');
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->string('stripe_id')->nullable();
            $table->string('amount');
            $table->string('mode');
            $table->string('type');
            $table->date('paid_at');
            $table->string('previous_balance')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
