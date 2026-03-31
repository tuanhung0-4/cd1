<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id(); // Kiểu dữ liệu là Big Increments (chuẩn cho khóa ngoại)
        $table->string('customer_name');
        $table->decimal('total_amount', 15, 2)->default(0);
        $table->string('status')->default('pending');
        $table->timestamps();
    });
}

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};