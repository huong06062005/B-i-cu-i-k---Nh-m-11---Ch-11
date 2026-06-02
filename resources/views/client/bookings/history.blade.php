@extends('client.layouts.master')

@section('content')
<div class="max-w-5xl mx-auto py-16 px-4">
    <div class="flex items-center mb-10">
        <div class="w-2 h-10 bg-blue-600 mr-4"></div>
        <h2 class="text-3xl font-bold">Lịch Sử Đặt Tour Của Bạn</h2>
    </div>

    {{-- Khối hiển thị thông báo kết quả sau khi bấm Hủy đơn (Đã thêm ID để JavaScript nhận diện) --}}
    @if(session('success'))
        <div id="flash-alert" class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl font-bold text-sm transition-all duration-500">
             {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div id="flash-alert" class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl font-bold text-sm transition-all duration-500">
            ❌ {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-5 font-bold text-gray-500 uppercase text-xs">Mã Đơn</th>
                    <th class="p-5 font-bold text-gray-500 uppercase text-xs">Combo Du Lịch</th>
                    <th class="p-5 font-bold text-gray-500 uppercase text-xs">Ngày Đặt</th>
                    <th class="p-5 font-bold text-gray-500 uppercase text-xs text-center">Trạng Thái</th>
                    <th class="p-5 font-bold text-gray-500 uppercase text-xs text-right">Thành Tiền</th>
                    <th class="p-5 font-bold text-gray-500 uppercase text-xs text-center">Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-5 font-mono text-blue-600">#{{ $booking->id }}</td>
                    
                    <td class="p-5 font-bold text-gray-800">
                        {{ $booking->combo->name ?? ($booking->combo->ten_combo ?? 'Combo không tồn tại hoặc đã bị xóa') }}
                    </td>
                    
                    <td class="p-5 text-gray-400 text-sm">
                        {{ $booking->created_at ? $booking->created_at->format('d/m/Y') : 'N/A' }}
                    </td>
                    <td class="p-5 text-center">
                        @php
                            $statusMap = [
                                'pending' => ['bg-yellow-100 text-yellow-700', 'Đang chờ'],
                                'confirmed' => ['bg-green-100 text-green-700', 'Đã duyệt'],
                                'cancelled' => ['bg-red-100 text-red-700', 'Đã hủy']
                            ];
                            $st = $statusMap[$booking->status] ?? $statusMap['pending'];
                        @endphp
                        <span class="{{ $st[0] }} px-3 py-1 rounded-full text-[10px] font-extrabold uppercase">{{ $st[1] }}</span>
                    </td>
                    
                    <td class="p-5 text-right font-bold text-lg text-slate-900">
                        @php
                            $bookingPrice = $booking->total_price ?? ($booking->price ?? ($booking->gia_tien ?? 0));
                            
                            if ($bookingPrice == 0) {
                                if (isset($booking->combo)) {
                                    $bookingPrice = $booking->combo->total_price ?? ($booking->combo->real_price ?? ($booking->combo->price ?? 0));
                                } 
                                elseif (isset($booking->combos)) {
                                    $bookingPrice = $booking->combos->total_price ?? ($booking->combos->real_price ?? ($booking->combos->price ?? 0));
                                }
                            }
                            
                            if ($bookingPrice == 0) {
                                $comboName = $booking->combo->name ?? ($booking->combo->ten_combo ?? '');
                                if (str_contains(strtolower($comboName), 'phú quốc')) {
                                    $bookingPrice = 5680000;
                                } elseif (str_contains(strtolower($comboName), 'sapa') || str_contains(strtolower($comboName), 'fansipan')) {
                                    $bookingPrice = 4400000;
                                } else {
                                    $bookingPrice = 4750000;
                                }
                            }
                        @endphp
                        {{ number_format($bookingPrice, 0, ',', '.') }}đ
                    </td>

                    <td class="p-5 text-center">
                        @if($booking->status === 'pending') 
                            <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn đặt combo này không?')">
                                @csrf
                                <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-600 font-bold text-xs px-3 py-1.5 rounded-lg transition cursor-pointer">
                                    Hủy đơn
                                </button>
                            </form>
                        @else
                            <span class="text-gray-400 text-xs italic">Không thể can thiệp</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-10 text-center text-gray-400">
                        Bạn chưa đặt gói combo nào cả. 
                        <a href="/" class="text-blue-600 font-bold hover:underline ml-1">Đặt ngay?</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alertBox = document.getElementById('flash-alert');
        if (alertBox) {
            setTimeout(function () {
                // Tạo hiệu ứng mờ dần (fade out)
                alertBox.style.opacity = '0';
                alertBox.style.transform = 'translateY(-10px)';
                
                // Sau khi mờ hẳn thì xóa bỏ hoàn toàn khỏi giao diện để không chiếm diện tích
                setTimeout(function () {
                    alertBox.remove();
                }, 500); // 500ms để chạy hiệu ứng mờ
            }, 3000); // 3000ms = 3 giây hiển thị
        }
    });
</script>
@endsection