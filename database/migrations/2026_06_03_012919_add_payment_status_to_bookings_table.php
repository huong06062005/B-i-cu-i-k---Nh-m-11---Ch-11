<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function paymentProcess($id)
{
    $booking = Booking::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    // Cập nhật trạng thái thanh toán thành đã thanh toán
    $booking->update([
        'payment_status' => 'paid'
    ]);

    return redirect()->route('booking.history')
                     ->with('success', 'Thanh toán hoàn tất! Đơn hàng của bạn đang chờ Admin duyệt.');
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            //
        });
    }
};
