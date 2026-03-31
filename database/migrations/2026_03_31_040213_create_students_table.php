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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            
            // Các cột dữ liệu theo yêu cầu của bạn:
            $table->string('name');
            $table->string('major');
            $table->string('email')->unique(); // unique() giúp đảm bảo email không trùng
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
