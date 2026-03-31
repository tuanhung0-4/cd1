@extends('layout.app')

@section('content')
<div class="max-w-5xl mx-auto p-6 pb-24">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Hệ Thống Đăng Ký 🎓</h1>
        <p class="text-gray-500 mt-2">Quản lý môn học và tín chỉ sinh viên thời gian thực</p>
    </div>

    @if(session('error')) 
        <div class="max-w-2xl mx-auto bg-red-50 text-red-600 p-4 rounded-2xl mb-6 border border-red-100 flex items-center gap-3 font-medium">
            <span>⚠️ {{ session('error') }}</span>
        </div> 
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="space-y-6">
            <div class="bg-white rounded-[2rem] p-6 shadow-xl shadow-gray-100 border border-gray-50">
                <h2 class="text-lg font-bold mb-5 text-gray-800 flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">+</div>
                    Môn Học Mới
                </h2>
                <form action="{{ route('courses.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="text" name="name" placeholder="Tên môn học..." class="w-full bg-gray-50 border-none rounded-2xl px-4 py-3 focus:ring-2 focus:ring-blue-400 transition-all outline-none" required>
                    <input type="number" name="credits" placeholder="Số tín chỉ" class="w-full bg-gray-50 border-none rounded-2xl px-4 py-3 focus:ring-2 focus:ring-blue-400 transition-all outline-none" required>
                    <button class="w-full bg-gray-900 text-white font-bold py-3 rounded-2xl hover:scale-[1.02] active:scale-95 transition-all shadow-lg shadow-gray-200">
                        Lưu Môn Học
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-[2rem] p-6 shadow-xl shadow-gray-100 border border-gray-50">
                <h2 class="text-lg font-bold mb-5 text-gray-800 flex items-center gap-2">
                    <div class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center">📝</div>
                    Ghi Danh
                </h2>
                <form action="{{ route('enrollments.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <select name="student_id" class="w-full bg-gray-50 border-none rounded-2xl px-4 py-3 focus:ring-2 focus:ring-indigo-400 outline-none" required>
                        <option value="">Chọn Sinh Viên</option>
                        @foreach($students as $s) <option value="{{ $s->id }}">{{ $s->name }}</option> @endforeach
                    </select>
                    <select name="course_id" class="w-full bg-gray-50 border-none rounded-2xl px-4 py-3 focus:ring-2 focus:ring-indigo-400 outline-none" required>
                        <option value="">Chọn Môn Học</option>
                        @foreach($courses as $c) <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->credits }} tín)</option> @endforeach
                    </select>
                    <button class="w-full bg-indigo-600 text-white font-bold py-3 rounded-2xl hover:shadow-indigo-200 hover:shadow-xl transition-all">
                        Xác Nhận Đăng Ký
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-gray-100 border border-gray-50">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Tiến Độ Tín Chỉ</h2>
                    <span class="text-xs font-bold text-gray-400 bg-gray-100 px-3 py-1 rounded-full">MAX 18 TÍN</span>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($studentCredits as $sc)
                    <div class="p-4 rounded-3xl border border-gray-100 hover:border-blue-200 transition-colors bg-gradient-to-br from-white to-gray-50">
                        <div class="flex justify-between items-start mb-3">
                            <span class="font-bold text-gray-700">{{ $sc->name }}</span>
                            <span class="text-[10px] font-black uppercase {{ $sc->total_credits >= 18 ? 'text-red-500' : 'text-blue-500' }}">
                                {{ round(($sc->total_credits ?? 0) / 18 * 100) }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 h-2 rounded-full overflow-hidden">
                            <div class="h-full transition-all duration-500 {{ $sc->total_credits >= 18 ? 'bg-red-500' : 'bg-blue-500' }}" 
                                 style="width: {{ min(($sc->total_credits ?? 0) / 18 * 100, 100) }}%"></div>
                        </div>
                        <div class="mt-2 flex justify-between items-center">
                            <span class="text-xs text-gray-400 font-medium italic">{{ $sc->major }}</span>
                            <span class="text-sm font-black text-gray-800">{{ $sc->total_credits ?? 0 }} <span class="text-gray-400 font-normal">/ 18</span></span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-gray-900 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-blue-200">
                <h2 class="text-lg font-bold mb-6 flex items-center gap-2">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    Ghi danh mới nhất
                </h2>
                <div class="space-y-4">
                    @foreach($enrollments->take(5) as $e)
                    <div class="flex justify-between items-center border-b border-gray-800 pb-4 last:border-0 last:pb-0">
                        <div>
                            <p class="font-bold text-blue-400">{{ $e->student->name }}</p>
                            <p class="text-xs text-gray-400 italic">Môn: {{ $e->course->name }}</p>
                        </div>
                        <span class="text-[10px] text-gray-500">{{ $e->created_at->diffForHumans() }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection