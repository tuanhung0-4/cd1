@extends('layout.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white rounded-[3rem] p-10 shadow-2xl shadow-gray-200 border border-gray-50">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-lg shadow-blue-200">
                👤
            </div>
            <h1 class="text-2xl font-black text-gray-900">Thêm Sinh Viên Mới</h1>
            <p class="text-gray-400 text-sm mt-1">Vui lòng nhập đầy đủ thông tin bên dưới</p>
        </div>

        <form action="{{ route('students.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-4">Tên sinh viên</label>
                <input type="text" name="name" placeholder="Ví dụ: Nguyễn Văn A" class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500 transition-all outline-none" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-4">Ngành học</label>
                <input type="text" name="major" placeholder="Ví dụ: Công nghệ thông tin" class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500 transition-all outline-none" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-400 uppercase mb-2 ml-4">Địa chỉ Email</label>
                <input type="email" name="email" placeholder="name@school.com" class="w-full bg-gray-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500 transition-all outline-none" required>
            </div>

            <div class="pt-4 flex gap-3">
                <a href="{{ route('students.index') }}" class="flex-1 bg-gray-100 text-gray-600 text-center font-bold py-4 rounded-2xl hover:bg-gray-200 transition">Hủy</a>
                <button type="submit" class="flex-[2] bg-blue-600 text-white font-bold py-4 rounded-2xl shadow-xl shadow-blue-100 hover:bg-blue-700 transition">Lưu Dữ Liệu</button>
            </div>
        </form>
    </div>
</div>
@endsection