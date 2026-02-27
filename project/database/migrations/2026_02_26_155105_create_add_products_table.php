<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('add_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_id'); // who added the product
            $table->string('product_name');
            $table->text('product_description');
            $table->json('brands'); // store all brand details as JSON
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('add_products');
    }
};