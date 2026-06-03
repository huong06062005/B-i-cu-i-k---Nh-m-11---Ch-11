@extends('client.layouts.master')

@section('content')
<div class="container mx-auto p-6" style="font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; max-width: 1200px; margin: 0 auto; min-height: 70vh;">
    <h1 class="text-2xl font-bold mb-6" style="font-size: 24px; font-weight: 700; margin-bottom: 25px; color: #1e293b; letter-spacing: -0.5px;">Danh sách đơn đặt Combo</h1>

    <div class="bg-white shadow-sm rounded-xl border border-slate-100 overflow-hidden" style="background: white; border-radius: 12px; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0; overflow: hidden;">
        <table class="min-w-full leading-normal" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <th style="padding: 14px 20px; font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Mã đơn</th>
                    <th style="padding: 14px 20px; font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Combo đã chọn</th>
                    <th style="padding: 14px 20px; font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Tổng tiền</th>
                    <th style="padding: 14px 20px; font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Thanh toán</th>
                    <th style="padding: 14px 20px; font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Trạng thái</th>
                    <th style="padding: 14px 20px; font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='transparent'">
                    
                    <td style="padding: 16px 20px; font-size: 13px; color: #64748b; font-weight: 500;">
                        #ORD-{{ $booking->id }}
                    </td>
                    
                    <td style="padding: 16px 20px; font-size: 13px; max-width: 350px;">
                        <p style="margin: 0; font-weight: 500; color: #1e293b; line-height: 1.5;">
                            {{ $booking->combo->name ?? 'Combo đã xóa' }}
                        </p>
                        <p style="margin: 4px 0 0 0; font-size: 11px; color: #94a3b8;">
                            Khởi hành: {{ \Carbon\Carbon::parse($booking->departure_date)->format('d/m/Y') }}
                        </p>
                    </td>
                    
                    <td style="padding: 16px 20px; font-size: 13px; font-weight: 600; color: #1e293b;">
                        {{ number_format($booking->total_price, 0, ',', '.') }} VNĐ
                    </td>
                    
                    <td style="padding: 16px 20px; font-size: 13px;">
                        @if(!empty($booking->note) && str_contains((string)$booking->note, '[Đã thanh toán]') || $booking->status == 'confirmed')
                            <span style="background-color: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; display: inline-block;">Đã thanh toán</span>
                        @else
                            <span style="background-color: #ffeeeb; color: #c2410c; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; display: inline-block;">Chưa thanh toán</span>
                        @endif
                    </td>
                    
                    <td style="padding: 16px 20px; font-size: 13px;">
                        @if($booking->status == 'pending')
                            <span style="background-color: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; display: inline-block;">Chờ duyệt</span>
                        @elseif($booking->status == 'confirmed')
                            <span style="background-color: #d1fae5; color: #065f46; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; display: inline-block;">Đã xác nhận</span>
                        @else
                            <span style="background-color: #f3f4f6; color: #374151; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; display: inline-block;">Đã hủy</span>
                        @endif
                    </td>
                    
                    <td style="padding: 16px 20px; font-size: 13px; vertical-align: middle;">
                        <div style="display: flex; gap: 8px; align-items: center; justify-content: flex-start;">
                            
                            @if($booking->status == 'pending' && (!isset($booking->note) || !str_contains((string)$booking->note, '[Đã thanh toán]')))
                                <a href="{{ route('booking.payment', $booking->id) }}" 
                                   style="background-color: #3b82f6; color: white; text-decoration: none; padding: 5px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; display: inline-block; white-space: nowrap; transition: background-color 0.2s;" 
                                   onmouseover="this.style.backgroundColor='#2563eb';" 
                                   onmouseout="this.style.backgroundColor='#3b82f6';">
                                    Thanh toán
                                </a>
                            @endif

                            @if($booking->status == 'pending')
                                <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn đặt tour này?')" style="margin: 0; display: inline-block;">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" 
                                            style="background-color: #ffffff; color: #ef4444; border: 1px solid #fca5a5; padding: 4px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; cursor: pointer; white-space: nowrap; transition: all 0.2s;" 
                                            onmouseover="this.style.backgroundColor='#fef2f2';" 
                                            onmouseout="this.style.backgroundColor='#ffffff';">
                                        Hủy đơn
                                    </button>
                                </form>
                            @else
                                <span style="color: #94a3b8; font-size: 12px; font-style: italic; white-space: nowrap;">Không thể thao tác</span>
                            @endif
                            
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 40px; text-align: center; color: #94a3b8; font-size: 13px;">
                        Bạn chưa có đơn đặt combo du lịch nào trên hệ thống.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection