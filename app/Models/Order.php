<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Cho phép lưu các trường này vào DB
    protected $fillable = [
        'customer_name', 
        'total_amount', 
        'status'
    ];

    /**
     * Thiết lập quan hệ: Một Đơn hàng có NHIỀU sản phẩm chi tiết
     * (One-to-Many)
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    /**
     * Helper: Trả về màu sắc tương ứng với trạng thái để hiển thị trên View
     */
    public function getStatusColorAttribute()
    {
        return [
            'pending'    => 'bg-orange-100 text-orange-600',
            'processing' => 'bg-blue-100 text-blue-600',
            'completed'  => 'bg-green-100 text-green-600',
        ][$this->status] ?? 'bg-gray-100 text-gray-600';
    }
}