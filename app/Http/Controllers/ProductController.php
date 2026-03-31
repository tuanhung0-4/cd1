<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. Hiển thị danh sách & Tìm kiếm theo tên
    public function index(Request $request)
    {
        $query = Product::query();
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $products = $query->latest()->get();
        return view('products.index', compact('products'));
    }

    // 2. Thêm sản phẩm mới
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category' => 'required'
        ]);
        Product::create($data);
        return back()->with('success', 'Đã thêm vào kho!');
    }

    // 3. Cập nhật tồn kho nhanh (+/-)
    public function updateStock(Request $request, Product $product)
    {
        $newQty = $product->quantity + $request->change;
        $product->update(['quantity' => max(0, $newQty)]); // Không cho số lượng âm
        return back();
    }

    // 4. Xóa sản phẩm
    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Đã xóa sản phẩm!');
    }
}