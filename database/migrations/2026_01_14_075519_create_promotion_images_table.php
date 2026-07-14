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
       Schema::create('promotion_images', function (Blueprint $table) {
    $table->id(); // ONLY auto increment
    $table->string('product_code')->nullable();
    $table->string('file_path')->nullable();
    $table->string('mobile_file_path')->nullable();
    $table->tinyInteger('status')->default(1); // ❌ no auto increment
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotion_images');
    }
};
