<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->decimal('price', 15, 2); // Giá tiền
        $table->integer('quantity')->default(0); // Số lượng tồn kho
        $table->string('category'); // Danh mục
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('products');
    }
};