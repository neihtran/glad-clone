<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_desc')->nullable();
            $table->longText('description')->nullable();
            $table->unsignedInteger('price')->default(0);    // giá niêm yết (đ)
            $table->unsignedInteger('sale_price')->nullable(); // giá sale (đ)
            $table->boolean('is_featured')->default(false);  // “Sản phẩm bán chạy”
            $table->unsignedInteger('stock')->default(0);
            $table->json('attributes')->nullable(); // chất liệu, đá, trọng lượng...
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
