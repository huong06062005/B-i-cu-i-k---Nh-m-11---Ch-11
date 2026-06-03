<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking; 
use App\Models\Combo;   
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Hiển thị form đặt combo
     */
    public function create($combo_id)
    {
        $combo = Combo::findOrFail($combo_id);
        return view('client.bookings.create', compact('combo'));
    }

    /**
     * Xử lý lưu đơn đặt combo vào database và chuyển hướng sang trang thanh toán
     */
    public function store(Request $request)
    {
        $request->validate([
            'combo_id'      => 'required|exists:combos,id',
            'customer_name' => 'required|string|max:255',
            'email'         => 'required|email',
            'phone'         => 'required|string|max:20',
            'adult_count'   => 'required|integer|min:1',
            'child_count'   => 'required|integer|min:0',
            'check_in'      => 'required|date',
            'note'          => 'nullable|string',
        ]);

        $combo = Combo::findOrFail($request->combo_id);

        $pricePerAdult = $combo->real_price > 0 ? $combo->real_price : ($combo->total_price ?? $combo->price ?? 4500000);
        $pricePerChild = $pricePerAdult * 0.7;

        $totalPrice = ($request->adult_count * $pricePerAdult) + ($request->child_count * $pricePerChild);

        $booking = Booking::create([
            'user_id'        => Auth::id(),
            'combo_id'       => $combo->id,
            'customer_name'  => $request->customer_name,
            'email'          => $request->email,
            'phone_number'   => $request->phone, 
            'adults'         => $request->adult_count,
            'children'       => $request->child_count,
            'departure_date' => $request->check_in,
            'total_price'    => $totalPrice, 
            'status'         => 'pending', // Mặc định là chờ duyệt
            'note'           => $request->note,
        ]);

        return redirect()->route('booking.payment', $booking->id)
                         ->with('success', 'Đặt combo thành công! Vui lòng hoàn tất thủ tục thanh toán.');
    }

    /**
     * Hiển thị giao diện quét mã QR thanh toán (VietQR)
     */
    public function payment($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('client.bookings.payment', compact('booking'));
    }

    /**
     * GIẢI PHÁP AN TOÀN TUYỆT ĐỐI: Mượn cột note để đánh dấu chuỗi 'Đã thanh toán'
     * Giữ nguyên status = 'pending' để bên Admin vẫn hiện "Chờ xử lý"
     */
    public function paymentProcess($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Lấy ghi chú cũ của khách (nếu có) và nối thêm từ khóa [Đã thanh toán] vào đầu hoặc cuối
        $currentNote = $booking->note ? $booking->note . ' ' : '';
        
        $booking->update([
            'status' => 'pending', // 🌟 Giữ nguyên pending để Admin thấy chữ "Chờ xử lý" và có nút Duyệt
            'note'   => $currentNote . '[Đã thanh toán]' // Đánh dấu trạng thái thanh toán vào đây
        ]);

        return redirect()->route('booking.history')
                         ->with('success', 'Thanh toán hoàn tất! Yêu cầu của bạn đang chờ hệ thống duyệt.');
    }

    /**
     * Hiển thị lịch sử đặt combo của khách hàng hiện tại
     */
    public function history()
    {
        $bookings = Booking::where('user_id', Auth::id())
                            ->with('combo')
                            ->latest()
                            ->get();

        return view('client.bookings.history', compact('bookings'));
    }

    /**
     * Xử lý khách hàng tự chủ động hủy đơn hàng
     */
    public function cancel($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Cho phép hủy khi trạng thái đơn là pending (Chờ duyệt)
        if ($booking->status !== 'pending') {
            return redirect()->back()->with('error', 'Không thể hủy đơn đặt này vì đã được xử lý.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Hủy đơn hàng thành công.');
    }
}