<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    // ĐÃ CẬP NHẬT: Thêm cột payment_status vào fillable để mở khóa quyền ghi dữ liệu
    protected $fillable = [
        'user_id',
        'combo_id',
        'customer_name',
        'email',
        'phone_number',   
        'adults',         
        'children',       
        'departure_date', 
        'total_price',
        'status',
        'payment_status', // 🔥 CHÍNH LÀ DÒNG NÀY: Mở khóa để Controller lưu được chữ 'paid'
        'note',
    ];

    /**
     * 1. Thiết lập mối quan hệ liên kết ngược với Model User
     * Mỗi đơn đặt tour (Booking) bắt buộc phải thuộc về một tài khoản Khách hàng (User)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * 2. Thiết lập mối quan hệ liên kết ngược với Model Combo
     */
    public function combo()
    {
        return $this->belongsTo(Combo::class, 'combo_id');
    }
}