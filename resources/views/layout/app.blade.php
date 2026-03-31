<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Tổng hợp</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; 
            -webkit-tap-highlight-color: transparent;
        }
        .active-tab { color: #3b82f6 !important; } /* Màu xanh Blue-500 */
        .inactive-tab { color: #9ca3af !important; } /* Màu xám Gray-400 */
    </style>
</head>
<body class="bg-gray-50 pb-32"> {{-- pb-32 để nội dung không bị Tab Bar che --}}

    <main class="min-h-screen">
        @yield('content')
    </main>

    <nav class="fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur-xl border-t border-gray-200 flex justify-around py-3 pb-8 shadow-2xl z-50">
        
        <a href="{{ route('students.index') }}" class="flex flex-col items-center no-underline transition-all {{ Request::is('students*') ? 'active-tab' : 'inactive-tab' }}">
            <svg class="w-6 h-6 mb-1" fill="currentColor" viewBox="0 0 20 20">
                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
            </svg>
            <span class="text-[10px] font-bold">Sinh Viên</span>
        </a>

        <a href="{{ route('enrollments.index') }}" class="flex flex-col items-center no-underline transition-all {{ Request::is('enrollments*') ? 'active-tab' : 'inactive-tab' }}">
            <div class="relative">
                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                @if(Request::is('enrollments*'))
                    <span class="absolute -top-1 -right-1 flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                @endif
            </div>
            <span class="text-[10px] font-bold">Đăng Ký</span>
        </a>

        <a href="{{ route('orders.index') }}" class="flex flex-col items-center no-underline transition-all {{ Request::is('orders*') ? 'active-tab' : 'inactive-tab' }}">
            <div class="relative">
                <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                @if(Request::is('orders*'))
                    <span class="absolute -top-1 -right-1 flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                @endif
            </div>
            <span class="text-[10px] font-bold">Đơn Hàng</span>
        </a>

        <a href="{{ route('products.index') }}" class="flex flex-col items-center no-underline transition-all {{ Request::is('products*') ? 'active-tab' : 'inactive-tab' }}">
            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            <span class="text-[10px] font-bold">Kho Hàng</span>
        </a>

    </nav>

</body>
</html>