@extends('layout.app') {{-- Đây là lệnh quan trọng nhất để hiện taskbar --}}

@section('content')
<div class="max-w-3xl mx-auto p-6 mt-4">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Sinh Viên</h1>
        <a href="{{ route('students.create') }}" class="bg-blue-500 text-white font-semibold py-2 px-5 rounded-full shadow-md hover:bg-blue-600 transition">
            + Thêm Mới
        </a>
    </div>

    {{-- Phần tìm kiếm --}}
    <form action="{{ route('students.index') }}" method="GET" class="bg-white p-4 rounded-3xl shadow-sm mb-6 flex space-x-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm tên..." class="flex-1 bg-gray-100 border-none rounded-2xl px-5 py-3 outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="bg-gray-800 text-white font-semibold py-3 px-6 rounded-2xl">Lọc</button>
    </form>

    {{-- Danh sách --}}
    <div class="space-y-4">
        @forelse ($students as $student)
            <div class="bg-white p-6 rounded-3xl shadow-sm flex justify-between items-center border border-gray-50">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $student->name }}</h3>
                    <p class="text-gray-500 font-medium">{{ $student->major }}</p>
                </div>
                <span class="text-gray-400 text-sm">{{ $student->email }}</span>
            </div>
        @empty
            <div class="bg-white p-10 rounded-3xl text-center text-gray-500">Chưa có sinh viên nào.</div>
        @endforelse
    </div>
</div>
@endsection