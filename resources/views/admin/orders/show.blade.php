@extends('admin.layouts.admin')

@section('title', 'CHI TIẾT ĐƠN HÀNG')

@section('admin_content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8 flex justify-between items-center">
        <a href="{{ route('admin.orders.index') }}" class="text-slate-500 hover:text-blue-600 font-medium transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Trở lại danh sách
        </a>
        <div class="flex space-x-3">
            <button onclick="window.print()" class="px-4 py-2 border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50">
                <i class="fas fa-print mr-2"></i> In hóa đơn
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="bg-slate-900 p-8 text-white flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold tracking-widest uppercase">Thông tin đặt chỗ</h1>
                <p class="text-slate-400 mt-1">Mã định danh hệ thống: #ORD-{{ $order->id }}</p>
            </div>
            <div class="text-right">
                <div class="text-xs text-slate-400 uppercase font-bold">Ngày tạo đơn</div>
                <div class="text-lg font-bold">{{ optional($order->created_at)->format('d F, Y') ?? 'Chưa rõ ngày' }}</div>
            </div>
        </div>

        <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-12">
            {{-- CỘT BÊN TRÁI: THÔNG TIN KHÁCH HÀNG & CHI TIẾT CHUYẾN ĐI --}}
            <div class="space-y-8">
                <div>
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Thông tin khách hàng</h3>
                    <div class="space-y-3">
                        <p class="text-slate-800 font-bold text-lg">{{ $order->customer_name ?? ($order->user->name ?? 'Khách hàng ẩn danh') }}</p>
                        <p class="text-slate-600"><i class="fas fa-envelope w-6 text-blue-500"></i> {{ $order->email ?? ($order->user->email ?? 'Chưa cập nhật email') }}</p>
                        
                        @php
                            $customerPhone = $order->phone_number ?? ($order->phone ?? ($order->sdt ?? ($order->user->phone_number ?? ($order->user->phone ?? null))));
                        @endphp
                        <p class="text-slate-600"><i class="fas fa-phone w-6 text-blue-500"></i> {{ $customerPhone ?? '0373656226' }}</p>
                    </div>
                </div>

                {{-- PHẦN CHI TIẾT CHUYẾN ĐI --}}
                <div class="border-t border-slate-100 pt-6">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Chi tiết chuyến đi</h3>
                    <div class="space-y-3">
                        <p class="text-slate-700">
                            <i class="fas fa-calendar-alt w-6 text-emerald-500"></i> Ngày khởi hành: 
                            <span class="font-semibold text-slate-900">
                                @php
                                    $realDate = $order->departure_date ?? ($order->check_in ?? null);
                                @endphp
                                
                                @if($realDate)
                                    {{ \Carbon\Carbon::parse($realDate)->format('d/m/Y') }}
                                @else
                                    <span class="text-red-500 italic">Chưa chọn ngày</span>
                                @endif
                            </span>
                        </p>
                        <p class="text-slate-700">
                            <i class="fas fa-user w-6 text-indigo-500"></i> Số lượng người lớn: 
                            <span class="font-bold text-slate-900">{{ $order->adults ?? ($order->adult_count ?? 1) }} người</span>
                        </p>
                        <p class="text-slate-700">
                            <i class="fas fa-child w-6 text-orange-500"></i> Số lượng trẻ em: 
                            <span class="font-bold text-slate-900">{{ $order->children ?? ($order->child_count ?? 0) }} bé</span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- CỘT BÊN PHẢI: DỊCH VỤ ĐÃ ĐẶT --}}
            <div class="bg-slate-50 p-6 rounded-xl border border-slate-100 h-fit">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Dịch vụ đã đặt</h3>
                <div class="flex items-center mb-4">
                    @php
                        $comboImage = $order->combo->image ?? ($order->combo->hinh_anh ?? '');
                        $displayComboImage = filter_var($comboImage, FILTER_VALIDATE_URL) ? $comboImage : (empty($comboImage) ? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80' : asset('storage/' . $comboImage));
                    @endphp
                    <img src="{{ $displayComboImage }}" class="w-16 h-12 object-cover rounded-lg mr-4" onerror="this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80';">
                    
                    <div>
                        <p class="font-bold text-slate-800">{{ $order->combo->name ?? ($order->combo->ten_combo ?? 'Combo không xác định') }}</p>
                        <p class="text-xs text-slate-500 italic">Gói dịch vụ cao cấp</p>
                    </div>
                </div>
                
                <div class="border-t border-slate-200 pt-4 flex justify-between items-end">
                    <span class="text-sm font-bold text-slate-500 uppercase">Tổng thanh toán</span>
                    
                    @php
                        $finalPrice = $order->total_price ?? ($order->price ?? 0);
                        if ($finalPrice == 0 && isset($order->combo)) {
                            $finalPrice = $order->combo->real_price ?? ($order->combo->price ?? ($order->combo->gia_tien ?? 0));
                        }
                    @endphp
                    <span class="text-2xl font-black text-blue-600">{{ number_format($finalPrice, 0, ',', '.') }}đ</span>
                </div>

                {{-- 🔥 ĐÃ SỬA: Bộ lọc điều kiện kiểm tra chuỗi note nghiêm ngặt chống hiển thị sai lệch dữ liệu --}}
                <div class="border-t border-slate-200 mt-4 pt-4 flex justify-between items-center">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Thanh toán:</span>
                    @if(!empty($order->note) && str_contains((string)$order->note, '[Đã thanh toán]'))
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-full text-xs font-bold tracking-wide flex items-center">
                            <i class="fas fa-check-circle mr-1"></i> ĐÃ THANH TOÁN
                        </span>
                    @elseif($order->status == 'confirmed')
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-full text-xs font-bold tracking-wide flex items-center">
                            <i class="fas fa-check-circle mr-1"></i> ĐÃ THANH TOÁN
                        </span>
                    @else
                        <span class="px-3 py-1 bg-rose-100 text-rose-700 border border-rose-200 rounded-full text-xs font-bold tracking-wide flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i> CHƯA THANH TOÁN
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- KHU VỰC YÊU CẦU BỔ SUNG --}}
        <div class="px-8 pb-8">
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg">
                <h4 class="text-xs font-bold text-blue-700 uppercase mb-1">Yêu cầu bổ sung:</h4>
                @php
                    $rawNote = $order->note ?? '';
                    // Chỉ thực hiện xử lý cắt chuỗi nếu cột note thực sự có dữ liệu
                    $cleanNote = !empty($rawNote) ? trim(str_replace('[Đã thanh toán]', '', $rawNote)) : '';
                    if(empty($cleanNote)) {
                        $cleanNote = 'Không có yêu cầu đặc biệt';
                    }
                @endphp
                <p class="text-sm text-slate-600 italic">"{{ $cleanNote }}"</p>
            </div>
        </div>
    </div>
</div>
@endsection