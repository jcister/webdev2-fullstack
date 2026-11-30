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
        Schema::create('products', function (Blueprint $table) {
            $table->id();                                    // Primary Key (BIGINT AUTO_INCREMENT)
            $table->string('name');                          // VARCHAR(255)
            $table->text('description')->nullable();         // TEXT (Optional)
            $table->decimal('price', 10, 2);                 // DECIMAL(10,2)
            $table->integer('stock')->default(0);            // INT with default 0
            $table->timestamps();                            // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
