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
     * Xử lý lưu đơn đặt combo vào database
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

        Booking::create([
            'user_id'        => Auth::id(),
            'combo_id'       => $combo->id,
            'customer_name'  => $request->customer_name,
            'email'          => $request->email,
            'phone_number'   => $request->phone, 
            'adults'         => $request->adult_count,
            'children'       => $request->child_count,
            'departure_date' => $request->check_in,
            'total_price'    => $totalPrice, 
            'status'         => 'pending', 
            'note'           => $request->note,
        ]);

        return redirect()->route('booking.history')
                         ->with('success', 'Bạn đã đặt combo thành công! Vui lòng chờ xác nhận.');
    }

    /**
     * Hiển thị lịch sử đặt combo
     */
    public function history()
    {
        $bookings = Booking::where('user_id', auth()->id())
                            ->with('combo')
                            ->latest()
                            ->get();

        return view('client.bookings.history', compact('bookings'));
    }

    /**
     * Xử lý khách hàng tự hủy đặt combo
     */
    public function cancel($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($booking->status !== 'pending') {
            return redirect()->back()->with('error', 'Không thể hủy đơn đặt này vì đã được xử lý.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Hủy đơn thành công.');
    }

    /**
     * Xử lý khi khách bấm "Tôi đã chuyển khoản xong"
     */
    public function markAsPaid($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Chỉ cho phép chuyển từ pending sang paid
        if ($booking->status === 'pending') {
            $booking->status = 'paid';
            $booking->save();
            
            return redirect()->back()->with('success', 'Đã báo thanh toán thành công! Hệ thống đang chờ Admin duyệt.');
        }

        return redirect()->back()->with('error', 'Trạng thái đơn hàng không hợp lệ.');
    }
}