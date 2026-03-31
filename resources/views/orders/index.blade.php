@extends('layout.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-black text-gray-900">Quản Lý Đơn Hàng 📦</h1>
        <a href="{{ route('orders.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold shadow-lg">
            + Tạo Đơn Mới
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-gray-100">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 font-bold text-gray-600">Mã Đơn</th>
                    <th class="px-6 py-4 font-bold text-gray-600">Khách Hàng</th>
                    <th class="px-6 py-4 font-bold text-gray-600">Tổng Tiền</th>
                    <th class="px-6 py-4 font-bold text-gray-600">Trạng Thái</th>
                    <th class="px-6 py-4 font-bold text-gray-600">Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $o)
                <tr class="border-b last:border-0 hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-bold text-blue-600">#{{ $o->id }}</td>
                    <td class="px-6 py-4 font-medium">{{ $o->customer_name }}</td>
                    <td class="px-6 py-4 font-black text-gray-900">{{ number_format($o->total_amount) }}đ</td>
                    <td class="px-6 py-4">
                        <span class="px-4 py-1 rounded-full text-[10px] font-black uppercase
                            {{ $o->status == 'pending' ? 'bg-orange-100 text-orange-600' : '' }}
                            {{ $o->status == 'processing' ? 'bg-blue-100 text-blue-600' : '' }}
                            {{ $o->status == 'completed' ? 'bg-green-100 text-green-600' : '' }}">
                            {{ $o->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('orders.show', $o->id) }}" class="text-indigo-600 font-bold hover:underline">Chi tiết →</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-20 text-center text-gray-400 italic">Chưa có đơn hàng nào.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection