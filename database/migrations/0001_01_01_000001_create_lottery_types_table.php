<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lottery_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Mahajana Sampatha", "Govisetha"
            $table->enum('category', ['NLB', 'DLB']); // National Lottery Board or Development Lottery Board
            $table->decimal('face_value', 10, 2); // Price per ticket in LKR
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lottery_types');
    }
};
