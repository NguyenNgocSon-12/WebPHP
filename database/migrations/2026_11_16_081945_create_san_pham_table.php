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
        Schema::create('san_pham', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('danh_muc_id')->constrained('danh_muc')->restrictOnDelete();
            $table->foreignId('thuong_hieu_id')->nullable()->constrained('thuong_hieu')->nullOnDelete();
            $table->string('ten_san_pham');
            $table->string('slug')->unique();
            $table->text('mo_ta')->nullable();
            $table->string('hinh_anh', 500)->nullable();
            $table->enum('trang_thai', ['dang_ban', 'ngung_ban'])->default('dang_ban');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('san_pham');
    }
};
