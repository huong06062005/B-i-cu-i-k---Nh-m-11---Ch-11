@extends('admin.layouts.admin') 
@section('title', 'QUẢN LÝ COMBO')

@section('admin_content')

{{-- Giữ lại thông báo lỗi hệ thống phòng khi có trục trặc DB --}}
@if(session('error'))
    <div class="alert-box mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl shadow-sm text-sm text-red-800 flex items-center font-semibold transition-all duration-500 mx-2 sm:mx-0">
        <i class="fas fa-exclamation-triangle mr-2 text-red-500 text-base flex-shrink-0"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

{{-- PHẦN ĐẦU TRANG: Tự bẻ từ dọc thành ngang linh hoạt trên điện thoại --}}
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 px-2 sm:px-0">
    <h2 class="text-lg sm:text-xl font-bold text-slate-800 uppercase tracking-tight">Danh sách Combo Du Lịch</h2>
    <a href="{{ route('admin.combos.create') }}" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg font-semibold transition-all shadow-sm flex items-center justify-center text-sm uppercase tracking-wider">
        <i class="fas fa-plus-circle mr-2"></i> Thêm combo mới
    </a>
</div>

{{-- BẢNG DỮ LIỆU: Bọc lớp overflow-x-auto tránh vỡ khung --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mx-2 sm:mx-0">
    <div class="w-full overflow-x-auto inline-block align-middle">
        <table class="w-full border-collapse min-w-[700px]">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="p-4 text-left text-xs font-bold text-slate-600 uppercase tracking-wider w-32">Hình ảnh</th>
                    <th class="p-4 text-left text-xs font-bold text-slate-600 uppercase tracking-wider">Thông tin Combo</th>
                    <th class="p-4 text-left text-xs font-bold text-slate-600 uppercase tracking-wider w-40">Đơn giá</th>
                    <th class="p-4 text-center text-xs font-bold text-slate-600 uppercase tracking-wider w-32">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse($combos as $item)
                <tr class="hover:bg-slate-50/50 transition-colors text-sm">
                    {{-- Cột hình ảnh combo --}}
                    <td class="p-4 whitespace-nowrap">
                        @php
                            $comboImage = $item->image ?? ($item->hinh_anh ?? '');
                            $displayImg = filter_var($comboImage, FILTER_VALIDATE_URL) ? $comboImage : (empty($comboImage) ? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80' : asset('storage/' . $comboImage));
                        @endphp
                        <img src="{{ $displayImg }}" alt="Ảnh Combo" class="w-24 h-16 object-cover rounded-xl border border-slate-200 p-0.5 shadow-sm bg-white" onerror="this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80';">
                    </td>
                    
                    {{-- Cột thông tin chi tiết: Chống tràn text bằng line-clamp --}}
                    <td class="p-4 max-w-[280px] sm:max-w-md">
                        <div class="font-bold text-slate-800 text-sm sm:text-base truncate" title="{{ $item->name ?? ($item->ten_combo ?? 'Chưa đặt tên') }}">
                            {{ $item->name ?? ($item->ten_combo ?? 'Chưa đặt tên') }}
                        </div>
                        <div class="text-xs text-slate-400 mt-1 line-clamp-2 sm:line-clamp-1 italic whitespace-normal sm:whitespace-nowrap" title="{{ trim(str_replace('[POPULAR]', '', $item->description ?? ($item->mo_ta ?? 'Chưa có mô tả ngắn gọn cho gói combo này.'))) }}">
                            {{ trim(str_replace('[POPULAR]', '', $item->description ?? ($item->mo_ta ?? 'Chưa có mô tả ngắn gọn cho gói combo này.'))) }}
                        </div>
                    </td>
                    
                    {{-- Cột hiển thị giá tiền --}}
                    <td class="p-4 whitespace-nowrap">
                        <span class="text-blue-600 font-bold text-sm sm:text-base bg-blue-50/60 px-3 py-1.5 rounded-lg border border-blue-100/50 inline-block">
                            @php
                                $displayPrice = $item->real_price ?? ($item->price ?? ($item->gia_tien ?? 0));
                            @endphp
                            {{ $displayPrice > 0 ? number_format($displayPrice, 0, ',', '.') . 'đ' : '0đ' }}
                        </span>
                    </td>
                    
                    {{-- Cột các hành động sửa, xóa --}}
                    <td class="p-4 text-center whitespace-nowrap">
                        <div class="flex justify-center items-center space-x-2">
                            <a href="{{ route('admin.combos.edit', $item->id) }}" class="w-8 h-8 flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg border border-transparent hover:border-blue-100 transition-all shadow-sm bg-slate-50/50" title="Chỉnh sửa combo">
                                <i class="fas fa-edit text-xs sm:text-sm"></i>
                            </a>
                            
                            <form action="{{ route('admin.combos.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Xác nhận xóa combo này khỏi hệ thống?')" class="inline m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg border border-transparent hover:border-red-100 transition-all shadow-sm bg-slate-50/50 cursor-pointer" title="Xóa combo">
                                    <i class="fas fa-trash-alt text-xs sm:text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-14 text-center bg-white">
                        <div class="flex flex-col items-center justify-center max-w-sm mx-auto">
                            <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-full flex items-center justify-center mb-3 text-slate-300">
                                <i class="fas fa-box-open text-xl"></i>
                            </div>
                            <p class="text-slate-400 text-xs font-medium">Chưa có dữ liệu combo nào trong hệ thống.</p>
                            <span class="text-[11px] text-slate-300 mt-1 block italic">Vui lòng bấm nút phía trên để thêm mới dữ liệu.</span>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection