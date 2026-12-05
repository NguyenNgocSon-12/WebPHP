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
        Schema::create('chi_tiet_gio_hang', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('gio_hang_id')->constrained('gio_hang')->cascadeOnDelete();
            $table->foreignId('bien_the_id')->constrained('bien_the_san_pham')->restrictOnDelete();
            $table->unsignedInteger('so_luong');
            $table->timestamps();

            $table->unique(['gio_hang_id', 'bien_the_id'], 'uq_gh_bt');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_gio_hang');
    }
};
