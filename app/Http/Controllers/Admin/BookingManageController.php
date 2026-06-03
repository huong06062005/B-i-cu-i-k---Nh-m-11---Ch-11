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
     * Đồng bộ theo giải pháp mượn cột "note" để check trạng thái thanh toán
     */
    public function updateStatus(Request $request, $id)
    {
        // 1. Validate dữ liệu đầu vào từ Form Admin (Chấp nhận confirmed, cancelled, pending)
        $request->validate([
            'status' => 'required|in:confirmed,cancelled,pending',
        ]);

        $order = Booking::findOrFail($id);

        // 2. Logic kiểm tra điều kiện an toàn: Nếu Admin chọn Duyệt đơn (confirmed)
        if ($request->status === 'confirmed') {
            // Kiểm tra chuỗi [Đã thanh toán] trong cột note có sẵn
            if (!str_contains((string)$order->note, '[Đã thanh toán]')) {
                return redirect()->back()
                                 ->with('error', 'Không thể phê duyệt đơn hàng #' . $id . ' do khách hàng chưa hoàn tất thủ tục thanh toán!');
            }
        }

        // 3. Cập nhật trạng thái hợp lệ ('confirmed' hoặc 'cancelled') vào cột status có sẵn
        $order->status = $request->status;
        $order->save();

        // 4. Redirect ngược lại trang danh sách đơn hàng kèm thông báo thành công
        // Thay vì ép cứng route, dùng redirect()->back() hoặc route() chuẩn của Admin máy em
        if (route('admin.orders.index')) {
            return redirect()->route('admin.orders.index')
                             ->with('success', 'Trạng thái đơn hàng #' . $id . ' đã được cập nhật thành thành công.');
        }

        return redirect()->back()->with('success', 'Trạng thái đơn hàng #' . $id . ' đã được cập nhật thành công.');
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