@extends('client.layouts.master')

@section('content')
<div class="max-w-5xl mx-auto py-16 px-4">
    <div class="flex items-center mb-10">
        <div class="w-2 h-10 bg-blue-600 mr-4"></div>
        <h2 class="text-3xl font-bold">Lịch Sử Đặt Tour Của Bạn</h2>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl font-bold text-sm">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl font-bold text-sm">
            ❌ {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-5 font-bold text-gray-500 uppercase text-xs">Mã Đơn</th>
                    <th class="p-5 font-bold text-gray-500 uppercase text-xs">Combo</th>
                    <th class="p-5 font-bold text-gray-500 uppercase text-xs text-center">Trạng Thái</th>
                    <th class="p-5 font-bold text-gray-500 uppercase text-xs text-right">Thành Tiền</th>
                    <th class="p-5 font-bold text-gray-500 uppercase text-xs text-center">Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-5 font-mono text-blue-600 font-bold">#{{ $booking->id }}</td>
                    
                    <td class="p-5 font-bold text-gray-800">
                        {{ $booking->combo->name ?? 'Combo đã bị xóa' }}
                    </td>
                    
                    <td class="p-5 text-center">
                        @php
                            $statusMap = [
                                'pending'   => ['bg-yellow-100 text-yellow-700', 'Chờ thanh toán'],
                                'paid'      => ['bg-blue-100 text-blue-700', 'Đang chờ duyệt'],
                                'confirmed' => ['bg-green-100 text-green-700', 'Đã xác nhận'],
                                'cancelled' => ['bg-red-100 text-red-700', 'Đã hủy']
                            ];
                            $st = $statusMap[$booking->status] ?? $statusMap['pending'];
                        @endphp
                        <span class="{{ $st[0] }} px-3 py-1 rounded-full text-[10px] font-extrabold uppercase">{{ $st[1] }}</span>
                    </td>
                    
                    <td class="p-5 text-right font-bold text-slate-900">
                        {{ number_format($booking->total_price, 0, ',', '.') }}đ
                    </td>

                    <td class="p-5 text-center space-y-2">
                        {{-- Nút "Tôi đã chuyển khoản" --}}
                        @if($booking->status === 'pending')
                            <form action="{{ route('bookings.markAsPaid', $booking->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-3 py-2 rounded-lg transition">
                                    Tôi đã chuyển khoản
                                </button>
                            </form>
                            <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Hủy đơn?')">
                                @csrf
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-bold underline">Hủy đơn</button>
                            </form>
                        
                        {{-- Trạng thái khác --}}
                        @else
                            <span class="text-gray-400 text-xs italic">Không thể thao tác</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-10 text-center text-gray-400">Bạn chưa có đơn hàng nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection