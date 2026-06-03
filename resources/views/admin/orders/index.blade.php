@extends('admin.layouts.admin')

@section('title', 'QUẢN LÝ ĐƠN HÀNG')

@section('admin_content')
{{-- PHẦN ĐẦU TRANG: TIÊU ĐỀ VÀ THỐNG KÊ --}}
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 px-2 sm:px-0">
    <h2 class="text-lg sm:text-xl font-bold text-slate-800 uppercase tracking-tight">Danh sách đơn đặt combo</h2>
    <div class="flex space-x-2">
        <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-md text-xs font-bold border border-blue-100 shadow-sm">
            Tổng: {{ isset($orders) ? $orders->count() : 0 }} đơn
        </span>
    </div>
</div>

{{-- BẢNG DỮ LIỆU: Bọc trong lớp overflow-x-auto để chống vỡ màn hình điện thoại --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden mx-2 sm:mx-0">
    <div class="w-full overflow-x-auto inline-block align-middle">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Mã Đơn</th>
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Khách hàng</th>
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Combo đã chọn</th>
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Ngày đặt</th>
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Trạng thái</th>
                    <th class="p-4 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @if(isset($orders) && $orders->count() > 0)
                    @foreach($orders as $order)
                    <tr class="hover:bg-slate-50/50 transition-colors text-sm">
                        {{-- Mã đơn hàng --}}
                        <td class="p-4 font-mono font-bold text-slate-400 whitespace-nowrap">#ORD-{{ $order->id }}</td>
                        
                        {{-- Thông tin khách hàng --}}
                        <td class="p-4 max-w-[220px]">
                            <div class="font-bold text-slate-800 truncate" title="{{ $order->customer_name ?? ($order->user->name ?? 'Khách vãng lai') }}">
                                {{ $order->customer_name ?? ($order->user->name ?? 'Khách vãng lai') }}
                            </div>
                            <div class="text-xs text-slate-400 mt-0.5 font-medium flex items-center">
                                <i class="fas fa-phone-alt mr-1 text-slate-300 text-[10px]"></i>
                                {{ $order->phone_number ?? ($order->phone ?? ($order->user->phone ?? 'Chưa cập nhật')) }}
                            </div>
                        </td>
                        
                        {{-- Tên Combo --}}
                        <td class="p-4 font-medium text-slate-700 max-w-[200px] truncate" title="{{ $order->combo->name ?? 'Combo du lịch' }}">
                            {{ $order->combo->name ?? 'Combo du lịch' }}
                        </td>
                        
                        {{-- Ngày đặt đơn --}}
                        <td class="p-4 text-slate-500 whitespace-nowrap text-xs">
                            {{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : date('d/m/Y H:i') }}
                        </td>
                        
                        {{-- Trạng thái đơn hàng --}}
                        <td class="p-4 whitespace-nowrap">
                            @if($order->status == 'pending')
                                <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold uppercase tracking-wider border border-amber-100 shadow-sm flex items-center w-fit">
                                    <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mr-1.5 animate-pulse"></span>Chờ xử lý
                                </span>
                            @elseif($order->status == 'confirmed')
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold uppercase tracking-wider border border-emerald-100 shadow-sm flex items-center w-fit">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5"></span>Đã xác nhận
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 text-[10px] font-bold uppercase tracking-wider border border-rose-100 shadow-sm flex items-center w-fit">
                                    <span class="w-1.5 h-1.5 bg-rose-500 rounded-full mr-1.5"></span>Đã hủy
                                </span>
                            @endif
                        </td>
                        
                        {{-- Các nút thao tác --}}
                        <td class="p-4 whitespace-nowrap">
                            <div class="flex justify-center items-center space-x-1.5">
                                {{-- Nút xem chi tiết --}}
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="p-2 hover:bg-blue-50 text-blue-600 rounded-lg transition-all border border-transparent hover:border-blue-100 shadow-sm bg-slate-50/50" title="Xem chi tiết">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                
                                {{-- Khối thao tác xử lý đơn hàng (Chỉ hiện khi trạng thái là pending) --}}
                                @if($order->status == 'pending')
                                    {{-- 1. Form Duyệt nhanh --}}
                                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" onsubmit="return confirm('Xác nhận phê duyệt đơn đặt combo này?')" class="inline m-0">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="confirmed">
                                        <button type="submit" class="p-1.5 px-2.5 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 hover:border-emerald-600 rounded-lg transition-all flex items-center space-x-1 shadow-sm font-semibold text-xs cursor-pointer" title="Xác nhận đơn">
                                            <i class="fas fa-check-circle"></i> <span>Duyệt nhanh</span>
                                        </button>
                                    </form>

                                    {{-- 2. FORM HỦY ĐƠN --}}
                                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn đặt combo này?')" class="inline m-0">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="p-1.5 px-2.5 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 rounded-lg transition-all flex items-center space-x-1 shadow-sm font-semibold text-xs cursor-pointer" title="Hủy đơn hàng">
                                            <i class="fas fa-ban"></i> <span>Hủy đơn</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="text-center py-14 text-slate-400 bg-white">
                            <div class="bg-slate-50 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3 border border-slate-100">
                                <i class="fas fa-folder-open text-slate-300 text-xl"></i>
                            </div>
                            <p class="text-xs font-medium">Không tìm thấy dữ liệu đơn đặt combo du lịch nào.</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection