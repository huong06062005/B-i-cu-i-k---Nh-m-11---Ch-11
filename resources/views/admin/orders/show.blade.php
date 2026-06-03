@extends('admin.layouts.admin')

@section('title', 'CHI TIẾT ĐƠN HÀNG')

@section('admin_content')
<div class="max-w-4xl mx-auto px-2 sm:px-4">
    {{-- THANH ĐIỀU HƯỚNG VÀ IN ẤN --}}
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <a href="{{ route('admin.orders.index') }}" class="text-slate-500 hover:text-blue-600 font-medium transition-colors text-sm sm:text-base flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Trở lại danh sách
        </a>
        <div class="flex space-x-3 w-full sm:w-auto">
            <button onclick="window.print()" class="w-full sm:w-auto px-4 py-2 border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 text-sm font-semibold flex items-center justify-center cursor-pointer shadow-sm">
                <i class="fas fa-print mr-2"></i> In hóa đơn
            </button>
        </div>
    </div>

    {{-- THẺ CHỨA TOÀN BỘ THÔNG TIN CHI TIẾT --}}
    <div class="bg-white rounded-xl sm:rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        
        {{-- PHẦN ĐẦU HÓA ĐƠN (BANNER ĐEN) --}}
        <div class="bg-slate-900 p-5 sm:p-8 text-white flex flex-col sm:flex-row justify-between items-start gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold tracking-wider uppercase">Thông tin đặt chỗ</h1>
                <p class="text-slate-400 text-xs sm:text-sm mt-1">Mã định danh hệ thống: <span class="font-mono text-blue-400 font-bold">#ORD-{{ $order->id }}</span></p>
            </div>
            <div class="sm:text-right">
                <div class="text-[10px] sm:text-xs text-slate-400 uppercase font-bold tracking-wider">Ngày tạo đơn</div>
                <div class="text-base sm:text-lg font-bold text-slate-200">{{ optional($order->created_at)->format('d F, Y') ?? 'Chưa rõ ngày' }}</div>
            </div>
        </div>

        {{-- KHỐI NỘI DUNG CHÍNH (GRID TỰ ĐỘNG CHUYỂN ĐỔI THEO MÀN HÌNH) --}}
        <div class="p-5 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
            
            {{-- CỘT BÊN TRÁI: THÔNG TIN KHÁCH HÀNG & CHI TIẾT CHUYẾN ĐI (Chiếm 7/12 cột trên PC) --}}
            <div class="lg:col-span-7 space-y-8">
                {{-- KHỐI KHÁCH HÀNG --}}
                <div>
                    <h3 class="text-[11px] sm:text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 flex items-center">
                        <span class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-2"></span> Thông tin khách hàng
                    </h3>
                    <div class="space-y-3 bg-slate-50/50 p-4 rounded-xl border border-slate-100">
                        <p class="text-slate-800 font-black text-base sm:text-lg">{{ $order->customer_name ?? ($order->user->name ?? 'Khách hàng ẩn danh') }}</p>
                        <p class="text-sm text-slate-600 flex items-center break-all"><i class="fas fa-envelope w-6 text-blue-500 flex-shrink-0"></i> {{ $order->email ?? ($order->user->email ?? 'Chưa cập nhật email') }}</p>
                        
                        @php
                            $customerPhone = $order->phone_number ?? ($order->phone ?? ($order->sdt ?? ($order->user->phone_number ?? ($order->user->phone ?? null))));
                        @endphp
                        <p class="text-sm text-slate-600 flex items-center"><i class="fas fa-phone w-6 text-blue-500 flex-shrink-0"></i> {{ $customerPhone ?? '0373656226' }}</p>
                    </div>
                </div>

                {{-- PHẦN CHI TIẾT CHUYẾN ĐI --}}
                <div class="border-t border-slate-100 pt-6">
                    <h3 class="text-[11px] sm:text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 flex items-center">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-2"></span> Chi tiết chuyến đi
                    </h3>
                    <div class="space-y-3.5 pl-1">
                        <div class="text-sm text-slate-700 flex items-center justify-between sm:justify-start gap-2 border-b border-dashed border-slate-100 pb-2 sm:border-0 sm:pb-0">
                            <span class="flex items-center text-slate-500"><i class="fas fa-calendar-alt w-6 text-emerald-500 flex-shrink-0"></i> Ngày khởi hành:</span>
                            <span class="font-bold text-slate-900">
                                @php
                                    $realDate = $order->departure_date ?? ($order->check_in ?? null);
                                @endphp
                                
                                @if($realDate)
                                    {{ \Carbon\Carbon::parse($realDate)->format('d/m/Y') }}
                                @else
                                    <span class="text-rose-500 italic font-medium">Chưa chọn ngày</span>
                                @endif
                            </span>
                        </div>
                        <div class="text-sm text-slate-700 flex items-center justify-between sm:justify-start gap-2 border-b border-dashed border-slate-100 pb-2 sm:border-0 sm:pb-0">
                            <span class="flex items-center text-slate-500"><i class="fas fa-user w-6 text-indigo-500 flex-shrink-0"></i> Số lượng người lớn:</span>
                            <span class="font-black text-slate-900 bg-indigo-50 text-indigo-700 px-2.5 py-0.5 rounded-md text-xs">{{ $order->adults ?? ($order->adult_count ?? 1) }} người</span>
                        </div>
                        <div class="text-sm text-slate-700 flex items-center justify-between sm:justify-start gap-2">
                            <span class="flex items-center text-slate-500"><i class="fas fa-child w-6 text-orange-500 flex-shrink-0"></i> Số lượng trẻ em:</span>
                            <span class="font-black text-slate-900 bg-orange-50 text-orange-700 px-2.5 py-0.5 rounded-md text-xs">{{ $order->children ?? ($order->child_count ?? 0) }} bé</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CỘT BÊN PHẢI: DỊCH VỤ ĐÃ ĐẶT (Chiếm 5/12 cột trên PC, luôn nằm gọn gàng khi xuống dòng trên Mobile) --}}
            <div class="lg:col-span-5 bg-slate-50 p-5 sm:p-6 rounded-xl border border-slate-100 h-fit flex flex-col justify-between">
                <div>
                    <h3 class="text-[11px] sm:text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Dịch vụ đã đặt</h3>
                    <div class="flex items-start sm:items-center mb-6">
                        @php
                            $comboImage = $order->combo->image ?? ($order->combo->hinh_anh ?? '');
                            $displayComboImage = filter_var($comboImage, FILTER_VALIDATE_URL) ? $comboImage : (empty($comboImage) ? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80' : asset('storage/' . $comboImage));
                        @endphp
                        <img src="{{ $displayComboImage }}" class="w-16 h-12 sm:w-20 sm:h-14 object-cover rounded-lg mr-4 border border-slate-200 shadow-sm flex-shrink-0" onerror="this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80';">
                        
                        <div class="min-w-0">
                            <p class="font-bold text-slate-800 text-sm sm:text-base leading-snug truncate">{{ $order->combo->name ?? ($order->combo->ten_combo ?? 'Combo không xác định') }}</p>
                            <p class="text-xs text-slate-400 italic mt-0.5">Gói dịch vụ cao cấp</p>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <div class="border-t border-slate-200 pt-4 flex justify-between items-end">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide">Tổng thanh toán</span>
                        
                        @php
                            $finalPrice = $order->total_price ?? ($order->price ?? 0);
                            if ($finalPrice == 0 && isset($order->combo)) {
                                $finalPrice = $order->combo->real_price ?? ($order->combo->price ?? ($order->combo->gia_tien ?? 0));
                            }
                        @endphp
                        <span class="text-xl sm:text-2xl font-black text-blue-600 leading-none">{{ number_format($finalPrice, 0, ',', '.') }}đ</span>
                    </div>

                    {{-- TRẠNG THÁI THANH TOÁN (Độ rộng tự co giãn chuẩn xác trên màn hình nhỏ) --}}
                    <div class="border-t border-slate-200 pt-4 flex justify-between items-center">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Thanh toán:</span>
                        @if(!empty($order->note) && str_contains((string)$order->note, '[Đã thanh toán]'))
                            <span class="px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[11px] font-bold tracking-wide flex items-center shadow-sm">
                                <i class="fas fa-check-circle mr-1 text-emerald-500"></i> ĐÃ THANH TOÁN
                            </span>
                        @elseif($order->status == 'confirmed')
                            <span class="px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[11px] font-bold tracking-wide flex items-center shadow-sm">
                                <i class="fas fa-check-circle mr-1 text-emerald-500"></i> ĐÃ THANH TOÁN
                            </span>
                        @else
                            <span class="px-3 py-1 bg-rose-50 text-rose-700 border border-rose-200 rounded-full text-[11px] font-bold tracking-wide flex items-center shadow-sm">
                                <i class="fas fa-exclamation-circle mr-1 text-rose-500"></i> CHƯA THANH TOÁN
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- KHU VỰC YÊU CẦU BỔ SUNG --}}
        <div class="px-5 pb-5 sm:px-8 sm:pb-8">
            <div class="bg-blue-50/70 border-l-4 border-blue-500 p-4 rounded-r-xl border-y border-r border-blue-100">
                <h4 class="text-xs font-bold text-blue-800 uppercase tracking-wider mb-1 flex items-center">
                    <i class="fas fa-comment-alt-dots mr-1.5 text-blue-500"></i> Yêu cầu bổ sung:
                </h4>
                @php
                    $rawNote = $order->note ?? '';
                    $cleanNote = !empty($rawNote) ? trim(str_replace('[Đã thanh toán]', '', $rawNote)) : '';
                    if(empty($cleanNote)) {
                        $cleanNote = 'Không có yêu cầu đặc biệt';
                    }
                @endphp
                <p class="text-xs sm:text-sm text-slate-600 italic font-medium leading-relaxed">"{{ $cleanNote }}"</p>
            </div>
        </div>
    </div>
</div>
@endsection