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
        Schema::create('equipment', function (Blueprint $table) {

            // Primary key
            $table->id();

            // Foreign key connecting equipment to its creator
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Equipment information
            $table->string('equipment_name');
            $table->string('category');
            $table->decimal('unit_price', 10, 2);
            $table->text('description');
            $table->string('availability_status');

            // Automatically creates created_at and updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
