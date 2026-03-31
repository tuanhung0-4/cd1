<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    // Cực kỳ quan trọng: Phải khai báo order_id và product_id
    protected $fillable = [
        'order_id', 
        'product_id', 
        'quantity', 
        'price'
    ];

    /**
     * Thiết lập quan hệ ngược lại: Một item thuộc về một Đơn hàng
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Thiết lập quan hệ: Lấy thông tin sản phẩm (Tên, Ảnh...) từ bảng Products
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}