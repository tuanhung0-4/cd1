@extends('layout.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 pb-20">
    <div class="bg-white rounded-[3rem] p-10 shadow-2xl border border-gray-50">
        <div class="mb-10 text-center">
            <h1 class="text-3xl font-black text-gray-900">Tạo Đơn Hàng Mới 🧾</h1>
            <p class="text-gray-400 mt-2">Chọn sản phẩm và nhập số lượng để tính tiền tự động</p>
        </div>

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            
            <div class="mb-8">
                <label class="block text-xs font-black text-gray-400 uppercase mb-3 ml-4">Khách hàng</label>
                <input type="text" name="customer_name" placeholder="Nhập tên khách..." 
                    class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500 outline-none" required>
            </div>

            <div class="mb-8">
                <label class="block text-xs font-black text-gray-400 uppercase mb-3 ml-4">Danh sách sản phẩm</label>
                <div class="space-y-3">
                    @forelse($products as $p)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl border border-transparent hover:border-blue-100 transition">
                        <div class="flex items-center gap-4">
                            <input type="checkbox" name="items[{{ $p->id }}][product_id]" value="{{ $p->id }}" class="w-5 h-5 rounded-lg text-blue-600 focus:ring-blue-500 border-gray-300">
                            <div>
                                <p class="font-bold text-gray-800">{{ $p->name }}</p>
                                <p class="text-xs text-blue-500 font-bold">{{ number_format($p->price) }}đ <span class="text-gray-400 font-normal ml-2">(Còn: {{ $p->stock }})</span></p>
                            </div>
                        </div>
                        <input type="number" name="items[{{ $p->id }}][quantity]" value="1" min="1" max="{{ $p->stock }}" 
                            class="w-20 bg-white border-none rounded-xl px-3 py-2 text-center font-bold shadow-sm focus:ring-1 focus:ring-blue-500">
                    </div>
                    @empty
                    <p class="text-center text-red-500 font-bold p-4 bg-red-50 rounded-2xl italic">Hết hàng trong kho!</p>
                    @endforelse
                </div>
            </div>

            <div class="flex gap-4">
                <a href="{{ route('orders.index') }}" class="flex-1 bg-gray-100 text-gray-500 text-center font-black py-4 rounded-2xl hover:bg-gray-200 transition">Hủy</a>
                <button type="submit" class="flex-[2] bg-blue-600 text-white font-black py-4 rounded-2xl shadow-xl shadow-blue-100 hover:bg-blue-700 transition">Xác Nhận Đơn Hàng</button>
            </div>
        </form>
    </div>
</div>
@endsection