<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('item_sale', function (Blueprint $table) {
            $table->id(); // Auto increment primary key
            $table->string('item_code', 6); // Item code (required, max 6 chars)
            $table->string('item_name', 50); // Item name (required, max 50 chars)
            $table->decimal('quantity', 10, 2)->default(0); // Quantity
            $table->date('expired_date')->nullable(); // Expired date
            $table->string('note', 60)->nullable(); // Optional note
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_sale');
    }
};
