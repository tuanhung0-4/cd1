@extends('layout.app')

@section('content')
<div class="max-w-xl mx-auto p-6">
    <h1 class="text-3xl font-extrabold text-gray-900 mb-6 tracking-tight">Kho Hàng 📦</h1>

    <form action="{{ route('products.index') }}" method="GET" class="mb-6">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm tên sản phẩm..." 
               class="w-full bg-gray-200 border-none rounded-2xl px-5 py-3 outline-none focus:ring-2 focus:ring-blue-500 transition">
    </form>

    <div class="bg-white rounded-[2.5rem] p-6 shadow-sm mb-8 border border-gray-100">
        <form action="{{ route('products.store') }}" method="POST" class="space-y-3">
            @csrf
            <input type="text" name="name" placeholder="Tên sản phẩm" class="w-full bg-gray-50 border-none rounded-2xl px-5 py-3 outline-none" required>
            <div class="flex gap-3">
                <input type="number" name="price" placeholder="Giá" class="w-1/2 bg-gray-50 border-none rounded-2xl px-5 py-3 outline-none" required>
                <input type="number" name="quantity" placeholder="SL" class="w-1/2 bg-gray-50 border-none rounded-2xl px-5 py-3 outline-none" required>
            </div>
            <input type="text" name="category" placeholder="Danh mục" class="w-full bg-gray-50 border-none rounded-2xl px-5 py-3 outline-none" required>
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-blue-100">Thêm vào kho</button>
        </form>
    </div>

    <div class="space-y-4">
        @foreach($products as $p)
        <div class="bg-white rounded-3xl p-5 shadow-sm border border-gray-50 flex justify-between items-center">
            <div class="flex-1">
                <h3 class="font-bold text-lg text-gray-800">{{ $p->name }}</h3>
                <p class="text-gray-400 text-xs font-medium">{{ number_format($p->price) }}đ • {{ $p->category }}</p>
                
                <div class="mt-2">
                    @if($p->quantity <= 0)
                        <span class="bg-red-100 text-red-600 text-[10px] px-2.5 py-1 rounded-full font-black uppercase tracking-tighter italic">Hết hàng</span>
                    @elseif($p->quantity < 5)
                        <span class="bg-orange-100 text-orange-600 text-[10px] px-2.5 py-1 rounded-full font-black uppercase tracking-tighter">Sắp hết hàng ({{ $p->quantity }})</span>
                    @else
                        <span class="bg-green-100 text-green-600 text-[10px] px-2.5 py-1 rounded-full font-black uppercase tracking-tighter font-bold">Còn hàng ({{ $p->quantity }})</span>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="flex items-center bg-gray-100 rounded-2xl p-1 border">
                    <form action="{{ route('products.updateStock', $p->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <button name="change" value="-1" class="w-8 h-8 flex items-center justify-center bg-white rounded-xl shadow-sm font-bold text-gray-500 hover:text-red-500">-</button>
                    </form>
                    <span class="px-2 font-black text-gray-700 min-w-[25px] text-center text-sm">{{ $p->quantity }}</span>
                    <form action="{{ route('products.updateStock', $p->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <button name="change" value="1" class="w-8 h-8 flex items-center justify-center bg-white rounded-xl shadow-sm font-bold text-gray-500 hover:text-blue-500">+</button>
                    </form>
                </div>
                
                <form action="{{ route('products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Xóa sản phẩm?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-gray-300 hover:text-red-500 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection