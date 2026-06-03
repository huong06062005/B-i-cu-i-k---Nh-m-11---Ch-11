@extends('client.layouts.master')

@section('content')
<div class="container mx-auto p-6" style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; max-width: 800px; margin: 0 auto; min-height: 75vh;">
    <div style="background: white; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); padding: 40px; margin-top: 30px; border: 1px solid #f0f0f0;">
        
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="background: #e6f4ea; color: #137333; display: inline-block; padding: 10px 20px; border-radius: 50px; font-weight: 600; font-size: 14px; margin-bottom: 15px;">
                ✓ Đặt đơn hàng thành công
            </div>
            <h2 style="color: #1f2937; font-size: 26px; font-weight: 700; margin: 0;">Cổng Thanh Toán Trực Tuyến</h2>
            <p style="color: #6b7280; font-size: 14px; margin-top: 5px;">Vui lòng quét mã QR chuyển khoản dưới đây để hoàn tất lịch trình</p>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center; align-items: flex-start;">
            
            <div style="flex: 1; min-width: 320px; background: #f8fafc; border-radius: 12px; padding: 25px; border: 1px solid #e2e8f0;">
                <h3 style="color: #334155; font-size: 16px; font-weight: 600; margin-top: 0; margin-bottom: 15px; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px;">
                    Chi tiết hóa đơn
                </h3>
                <div style="font-size: 14px; color: #475569; line-height: 2;">
                    <div style="display: flex; justify-content: space-between;">
                        <span>Mã đơn hàng:</span>
                        <strong style="color: #1e293b;">#{{ $booking->id }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Khách hàng:</span>
                        <strong style="color: #1e293b;">{{ $booking->customer_name }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; gap: 10px;">
                        <span>Gói Combo:</span>
                        <strong style="color: #1e293b; text-align: right; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $booking->combo->name ?? 'Combo Du Lịch' }}
                        </strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Ngày khởi hành:</span>
                        <strong style="color: #1e293b;">{{ \Carbon\Carbon::parse($booking->departure_date)->format('d/m/Y') }}</strong>
                    </div>
                    
                    <div style="margin-top: 20px; padding-top: 15px; border-top: 1px dashed #cbd5e1; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 15px; font-weight: 600; color: #1e293b;">Số tiền cần quét:</span>
                        <strong style="color: #dc2626; font-size: 20px; font-weight: 700;">
                            {{ number_format($booking->total_price, 0, ',', '.') }} đ
                        </strong>
                    </div>
                </div>
            </div>

            <div style="flex: 1; min-width: 300px; text-align: center; max-width: 360px;">
                <div style="background: #ffffff; border: 2px solid #2563eb; border-radius: 16px; padding: 20px; box-shadow: 0 4px 12px rgba(37,99,235,0.08); position: relative;">
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding: 0 5px;">
                        <span style="font-size: 13px; font-weight: bold; color: #2563eb; tracking-wider: 1px;">VietQR</span>
                        <span style="font-size: 11px; background: #eff6ff; color: #1e40af; padding: 2px 8px; border-radius: 4px; font-weight: 600;">Chuyển xu hướng 24/7</span>
                    </div>

                    <div style="background: #f8fafc; border-radius: 8px; padding: 10px; display: inline-block; margin-bottom: 15px;">
                        <img src="https://api.vietqr.io/image/970422-0000123456789-QZ7pYgX.jpg?amount={{ $booking->total_price }}&addInfo=VIETTRAVEL%20MA%20DON%20{{ $booking->id }}&accountName=CONG%20THANH%20TOAN%20VIETTRAVEL" 
                             alt="Mã QR Chuyển Khoản Đồ Án" 
                             style="margin: 0 auto; width: 220px; height: 220px; display: block; object-fit: contain; border-radius: 4px;"
                             onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=VietTravel_DonHang_{{ $booking->id }}_Tien_{{ $booking->total_price }}'">
                    </div>

                    <p style="font-size: 12px; color: #64748b; margin: 0; font-style: italic;">
                        Ứng dụng ngân hàng (Mobile Banking) quét mã để tự động điền số tiền & nội dung.
                    </p>
                </div>
            </div>

        </div>

        <div style="margin-top: 40px; text-align: center; border-top: 1px solid #f0f0f0; padding-top: 25px;">
            <div style="max-width: 400px; margin: 0 auto; display: flex; flex-direction: column; gap: 12px;">
                
                <form action="{{ route('booking.payment.process', $booking->id) }}" method="POST" id="paymentForm" style="width: 100%; margin: 0;">
                    @csrf
                    <button type="submit" id="btnSubmit" style="background-color: #2563eb; color: white; border: none; padding: 14px 28px; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; width: 100%; transition: all 0.2s; box-shadow: 0 4px 6px rgba(37,99,235,0.2);">
                        Xác nhận đã chuyển khoản thành công
                    </button>
                </form>

                <a href="{{ route('booking.history') }}" id="btnPayLater" style="background-color: #f1f5f9; color: #475569; text-decoration: none; padding: 12px 28px; border-radius: 8px; font-size: 15px; font-weight: 600; display: block; border: 1px solid #cbd5e1; transition: all 0.2s; box-sizing: border-box;">
                    Thanh toán sau (Về lịch sử đặt tour)
                </a>
                
            </div>

            <div id="loadingSection" style="display: none; margin-top: 15px;">
                <div style="border: 3px solid #f3f4f6; border-top: 3px solid #2563eb; border-radius: 50%; width: 30px; height: 30px; animation: spin 0.8s linear infinite; margin: 0 auto 10px auto;"></div>
                <p style="color: #475569; font-size: 13px; font-style: italic;">Hệ thống đang kiểm duyệt giao dịch tự động, vui lòng đợi...</p>
            </div>
        </div>

    </div>
</div>

<style>
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    #btnSubmit:hover {
        background-color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 6px 12px rgba(37,99,235,0.3);
    }
    #btnPayLater:hover {
        background-color: #e2e8f0;
        color: #1e293b;
    }
</style>

<script>
    // Xử lý hiệu ứng delay chuyển hướng 2 giây cho nút Xác nhận chuyển khoản
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        document.getElementById('btnSubmit').style.display = 'none';
        document.getElementById('btnPayLater').style.display = 'none'; // Ẩn luôn nút thanh toán sau khi đang xử lý
        document.getElementById('loadingSection').style.display = 'block';
        
        var form = this;
        setTimeout(function() {
            form.submit();
        }, 2000);
    });
</script>
@endsection