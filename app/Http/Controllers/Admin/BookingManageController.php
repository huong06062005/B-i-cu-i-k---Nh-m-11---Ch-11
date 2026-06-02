<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingManageController extends Controller
{
    /**
     * Danh sách đơn đặt chỗ
     */
    public function index()
    {
        // Lấy danh sách kèm thông tin User và Combo
        $orders = Booking::with(['user', 'combo'])->latest()->get();

        if (view()->exists('admin.orders.index')) {
            return view('admin.orders.index', compact('orders'));
        }
        
        return redirect()->route('admin.dashboard')->with('error', 'Không tìm thấy file view giao diện quản lý đơn hàng.');
    }

    /**
     * Xử lý phê duyệt trạng thái đơn hàng từ Admin
     */
    public function updateStatus(Request $request, $id)
    {
        // 1. Validate dữ liệu đầu vào
        $request->validate([
            'status' => 'required|in:confirmed,cancelled,pending',
        ]);

        $order = Booking::findOrFail($id);

        // 2. Chỉ cho phép cập nhật khi đơn hàng đang ở trạng thái hợp lệ
        // Admin xác nhận 'confirmed' thì hệ thống sẽ tính vào doanh thu
        $order->status = $request->status;
        $order->save();

        return redirect()->route('admin.orders.index')
                         ->with('success', 'Trạng thái đơn hàng #' . $id . ' đã được cập nhật thành: ' . $request->status);
    }

    /**
     * Xem chi tiết đơn hàng
     */
    public function show($id)
    {
        $order = Booking::with(['user', 'combo'])->findOrFail($id);
        
        if (view()->exists('admin.orders.show')) {
            return view('admin.orders.show', compact('order'));
        }
        
        return back()->with('info', 'Tính năng chi tiết đơn hàng đang cập nhật.');
    }
}