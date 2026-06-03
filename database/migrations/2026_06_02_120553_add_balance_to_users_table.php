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
        Schema::table('users', function (Blueprint $table) {
            // Thêm cột số dư tài khoản (Ví điện tử nội bộ)
            // Đặt mặc định ban đầu là 20.000.000đ để tiện chạy thử nghiệm (test) chức năng trừ tiền
            $table->decimal('balance', 15, 2)->default(20000000);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Xóa cột balance nếu thực hiện lệnh rollback migration
            $table->dropColumn('balance');
        });
    }
};