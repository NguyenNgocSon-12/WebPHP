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
        Schema::create('chi_tiet_don_hang', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('don_hang_id')->constrained('don_hang')->cascadeOnDelete();
            $table->foreignId('bien_the_id')->constrained('bien_the_san_pham')->restrictOnDelete();
            $table->string('ten_san_pham');
            $table->string('kich_thuoc', 30)->default('');
            $table->string('mau_sac', 50)->default('');
            $table->unsignedInteger('so_luong');
            $table->decimal('don_gia', total: 12, places: 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_don_hang');
    }
};
