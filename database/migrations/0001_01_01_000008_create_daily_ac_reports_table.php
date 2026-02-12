<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Daily Accounting Report (Grand Total Balancing)
        Schema::create('daily_ac_reports', function (Blueprint $table) {
            $table->id();
            $table->date('report_date')->unique();

            // Cash denomination breakdown
            $table->integer('cash_5000_count')->default(0);
            $table->integer('cash_2000_count')->default(0);
            $table->integer('cash_1000_count')->default(0);
            $table->integer('cash_500_count')->default(0);
            $table->integer('cash_100_count')->default(0);
            $table->integer('cash_50_count')->default(0);
            $table->integer('cash_20_count')->default(0);
            $table->integer('cash_10_count')->default(0);
            $table->decimal('coins_total', 12, 2)->default(0);

            // Computed totals
            $table->decimal('cash_total', 14, 2)->default(0); // Sum of all denominations
            $table->decimal('total_winnings', 14, 2)->default(0); // All winning tickets returned
            $table->decimal('bank_deposits', 14, 2)->default(0); // Money deposited to bank
            $table->decimal('total_expenses', 14, 2)->default(0); // Sum of daily expenses
            $table->decimal('total_tickets_sold_value', 14, 2)->default(0); // Expected total from sales

            // Grand total = cash + winnings + bank_deposits - expenses
            $table->decimal('grand_total', 14, 2)->default(0);

            // Discrepancy = grand_total - total_tickets_sold_value
            $table->decimal('discrepancy', 14, 2)->default(0);
            $table->enum('discrepancy_status', ['balanced', 'excess', 'shortage'])->default('balanced');

            $table->boolean('is_finalized')->default(false);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_ac_reports');
    }
};
