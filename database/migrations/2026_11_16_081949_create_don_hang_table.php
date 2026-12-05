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
        Schema::create('don_hang', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('khach_hang_id')->constrained('khach_hang')->restrictOnDelete();
            $table->string('ho_ten_nhan', 150);
            $table->string('so_dien_thoai_nhan', 20);
            $table->string('dia_chi_nhan', 500);
            $table->decimal('tong_tien', total: 14, places: 2)->default(0);
            $table->enum('phuong_thuc_thanh_toan', ['COD', 'chuyen_khoan'])->default('COD');
            $table->enum('trang_thai', ['cho_xac_nhan', 'dang_xu_ly', 'dang_giao', 'hoan_thanh', 'da_huy'])->default('cho_xac_nhan');
            $table->text('ghi_chu')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('don_hang');
    }
};
