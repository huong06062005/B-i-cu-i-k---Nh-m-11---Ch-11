<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Combo;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. Thống kê số lượng
        $totalCombos   = Combo::count();
        $totalBookings = Booking::count();
        
        // Kiểm tra nếu bảng users có cột 'role' thì lọc, không thì đếm hết
        $totalUsers = Schema::hasColumn('users', 'role') 
            ? User::where('role', 'user')->count() 
            : User::count();

        // 2. TÍNH DOANH THU CHUẨN: CHỈ LẤY ĐƠN ĐÃ XÁC NHẬN (CONFIRMED)
        $totalRevenue = Booking::where('status', 'confirmed')->sum('total_price');

        // 3. Thống kê trạng thái đơn hàng
        $statusCounts = Booking::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $confirmedCount = $statusCounts['confirmed'] ?? 0;
        $pendingCount   = $statusCounts['pending']   ?? 0;
        $cancelledCount = $statusCounts['cancelled'] ?? 0;
        $paidCount      = $statusCounts['paid']      ?? 0;

        // 4. Tính toán phần trăm (tránh lỗi chia cho 0)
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

    public function users()
    {
        $users = Schema::hasColumn('users', 'role') 
            ? User::where('role', 'user')->latest()->get() 
            : User::latest()->get();

        return view('admin.users.index', compact('users'));
    }
}