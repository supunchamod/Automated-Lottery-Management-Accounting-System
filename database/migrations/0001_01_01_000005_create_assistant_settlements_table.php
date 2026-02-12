<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // C+W (Cash + Winnings) settlement for each assistant
        Schema::create('assistant_settlements', function (Blueprint $table) {
            $table->id();
            $table->date('settlement_date');
            $table->foreignId('sales_assistant_id')->constrained('sales_assistants');
            $table->decimal('total_issued_value', 12, 2); // Total value of tickets taken
            $table->decimal('cash_returned', 12, 2)->default(0); // Cash (C) returned
            $table->decimal('winnings_returned', 12, 2)->default(0); // Winning tickets (W) returned
            $table->decimal('total_returned', 12, 2)->default(0); // C + W
            $table->decimal('balance', 12, 2)->default(0); // total_returned - total_issued_value (negative = shortage/credit)
            $table->enum('status', ['balanced', 'shortage', 'excess'])->default('balanced');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();

            $table->index(['settlement_date', 'sales_assistant_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assistant_settlements');
    }
};
