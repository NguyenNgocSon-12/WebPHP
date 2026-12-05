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
        Schema::create('nhan_vien', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tai_khoan_id')->unique()->constrained('tai_khoan')->restrictOnDelete();
            $table->string('ma_nhan_vien', 30)->unique();
            $table->string('ho_ten', 150);
            $table->string('so_dien_thoai', 20)->nullable();
            $table->string('chuc_vu', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nhan_vien');
    }
};
