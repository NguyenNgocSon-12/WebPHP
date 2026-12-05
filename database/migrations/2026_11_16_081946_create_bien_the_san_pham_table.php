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
        Schema::create('bien_the_san_pham', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('san_pham_id')->constrained('san_pham')->restrictOnDelete();
            $table->string('sku', 100)->unique();
            $table->string('kich_thuoc', 30)->default('');
            $table->string('mau_sac', 50)->default('');
            $table->decimal('gia', total: 12, places: 2);
            $table->unsignedInteger('so_luong')->default(0);
            $table->timestamps();

            $table->unique(['san_pham_id', 'kich_thuoc', 'mau_sac'], 'uq_bien_the');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bien_the_san_pham');
    }
};
