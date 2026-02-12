<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Daily stock arrival records
        Schema::create('daily_stocks', function (Blueprint $table) {
            $table->id();
            $table->date('stock_date');
            $table->foreignId('lottery_type_id')->constrained('lottery_types');
            $table->integer('quantity'); // Number of tickets received
            $table->decimal('face_value', 10, 2); // Unit price at time of entry
            $table->decimal('total_value', 12, 2); // quantity * face_value
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();

            $table->index(['stock_date', 'lottery_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_stocks');
    }
};
