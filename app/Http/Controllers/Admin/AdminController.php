<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Combo;
use App\Models\Booking;
use Illuminate\Http\Request; // Khai báo thêm Request để xử lý Form Update
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    /**
     * Ý NGHĨA HÀM: Hiển thị màn hình Dashboard thống kê.
     * Tự động tính toán doanh thu, số lượng combo, tài khoản và phần trăm trạng thái đơn hàng.
     */
    public function dashboard()
    {
        // 1. Thống kê số lượng tổng quan
        $totalCombos   = Combo::count();
        $totalBookings = Booking::count();
        
        // Kiểm tra an toàn: nếu bảng users có cột 'role' thì lọc, không thì đếm hết
        $totalUsers = Schema::hasColumn('users', 'role') 
            ? User::where('role', 'user')->count() 
            : User::count();

        // 2. Tính doanh thu chuẩn: Chỉ cộng dồn tiền các đơn đã duyệt (confirmed)
        $totalRevenue = Booking::where('status', 'confirmed')->sum('total_price');

        // 3. Thống kê số lượng theo từng trạng thái đơn hàng
        $statusCounts = Booking::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $confirmedCount = $statusCounts['confirmed'] ?? 0;
        $pendingCount   = $statusCounts['pending']   ?? 0;
        $cancelledCount = $statusCounts['cancelled'] ?? 0;
        $paidCount      = $statusCounts['paid']      ?? 0;

        // 4. Tính toán phần trăm tỷ lệ (Bắt lỗi tránh việc chia cho số 0)
        $totalValid = $totalBookings > 0 ? $totalBookings : 1;
        $confirmedPercentage = round(($confirmedCount / $totalValid) * 100);
        $pendingPercentage   = round(($pendingCount / $totalValid) * 100);
        $cancelledPercentage = round(($cancelledCount / $totalValid) * 100);

        return view('admin.dashboard', compact(
            'totalCombos', 'totalBookings', 'totalRevenue', 'totalUsers',
            'confirmedPercentage', 'pendingPercentage', 'cancelledPercentage',
            'confirmedCount', 'pendingCount', 'cancelledCount', 'paidCount'
        ));
    }

    /**
     * Ý NGHĨA HÀM: Hiển thị danh sách tài khoản thành viên ra màn hình Admin.
     */
    public function users()
    {
        $users = Schema::hasColumn('users', 'role') 
            ? User::where('role', 'user')->latest()->get() 
            : User::latest()->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Ý NGHĨA HÀM: Xóa sổ tài khoản thành viên khỏi hệ thống một cách an toàn.
     * Chạy theo cơ chế xóa sạch liên đới (Cascade): Xóa toàn bộ đơn đặt tour của người này trước, sau đó xóa tài khoản.
     */
    public function destroyUser($id)
    {
        // 1. Tìm tài khoản cần xóa theo mã ID, nếu không thấy tự động hiện lỗi 404
        $user = User::findOrFail($id);
        
        // 2. XÓA LIÊN ĐỚI: Chạy vào bảng bookings xóa sạch các đơn hàng liên quan đến tài khoản này trước
        Booking::where('user_id', $user->id)->delete();

        // 3. Sau khi bảng con (bookings) đã sạch bóng, tiến hành xóa tài khoản ở bảng cha (users)
        $user->delete();

        // 4. Điều hướng quay lại trang danh sách và phát thông báo chữ xanh thành công
        return redirect()->route('admin.users.index')->with('success', 'Đã xóa tài khoản và toàn bộ đơn hàng liên quan thành công!');
    }

    /**
     * 🔥 CHỨC NĂNG ĐÃ THÊM: Hiển thị giao diện Form sửa tài khoản thành viên.
     * Tìm thông tin User cũ và đổ dữ liệu sạch ra ngoài view admin.users.edit.
     */
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * 🔥 CHỨC NĂNG ĐÃ THÊM: Tiến hành lưu cập nhật vai trò mới vào cơ sở dữ liệu.
     * Chạy khi Admin chọn xong quyền Admin/User ở Form và bấm nút "Lưu cập nhật".
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Kiểm tra tính hợp lệ dữ liệu: Quyền nhận vào bắt buộc phải là 'admin' hoặc 'user'
        $request->validate([
            'role' => 'required|in:admin,user',
        ], [
            'role.required' => 'Vui lòng chọn vai trò phân quyền!',
        ]);

        // Tiến hành đè dữ liệu vai trò mới vào cột role dưới MySQL
        $user->update([
            'role' => $request->role
        ]);

        // Quay ngược trở lại trang danh sách và phát thông báo chữ xanh báo thành công
        return redirect()->route('admin.users.index')->with('success', 'Cập nhật vai trò thành công!');
    }
}