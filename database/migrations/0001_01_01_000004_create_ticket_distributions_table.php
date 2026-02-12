<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tickets distributed to each sales assistant
        Schema::create('ticket_distributions', function (Blueprint $table) {
            $table->id();
            $table->date('distribution_date');
            $table->foreignId('sales_assistant_id')->constrained('sales_assistants');
            $table->foreignId('lottery_type_id')->constrained('lottery_types');
            $table->integer('quantity_issued'); // Tickets given to assistant
            $table->decimal('face_value', 10, 2); // Unit price
            $table->decimal('total_value', 12, 2); // quantity_issued * face_value
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();

            $table->index(['distribution_date', 'sales_assistant_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_distributions');
    }
};
