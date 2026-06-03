<header class="bg-white shadow-sm sticky top-0 z-50" x-data="{ openMobileMenu: false }">
    <div class="container mx-auto px-4 sm:px-6 lg:px-10 h-20 flex justify-between items-center">
        <a href="/" class="flex items-center space-x-2 flex-shrink-0">
            <div class="w-8 h-8 bg-blue-600 rounded flex items-center justify-center text-white">
                <i class="fas fa-paper-plane text-sm"></i>
            </div>
            <span class="text-xl font-black text-slate-800 tracking-tighter uppercase">VietTravel</span>
        </a>

        <nav class="hidden md:flex space-x-8 font-bold text-[11px] uppercase tracking-widest text-slate-500">
            <a href="/" class="hover:text-blue-600 transition-colors">Trang chủ</a>
            <a href="{{ route('combos.index') }}" class="hover:text-blue-600 transition-colors">Gói Combo</a>
            <a href="{{ route('contact') }}" class="hover:text-blue-600 transition-colors">Liên hệ</a>
        </nav>

        <div class="hidden md:flex items-center space-x-4">
            @guest
                <a href="{{ route('login') }}" class="text-[11px] font-bold text-slate-600 uppercase hover:text-blue-600">Đăng nhập</a>
                <a href="{{ route('register') }}" class="bg-[#1a1a2e] text-white px-6 py-2.5 rounded text-[11px] font-black uppercase tracking-widest shadow-lg hover:bg-blue-600 transition-all">
                    Đăng ký ngay
                </a>
            @else
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <span class="block text-[10px] text-slate-400 font-bold uppercase tracking-tight">Thành viên</span>
                        <span class="text-xs font-black text-blue-600 italic">Chào, {{ Auth::user()->name }}</span>
                    </div>

                    <a href="{{ route('booking.history') }}" 
                       class="inline-flex items-center gap-2 border-2 border-slate-800 text-slate-800 hover:bg-slate-100 px-4 py-2 rounded font-bold text-[11px] uppercase tracking-wide transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Lịch sử đặt tour
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="m-0 inline-block">
                        @csrf
                        <button type="submit" class="border-2 border-slate-800 text-slate-800 px-4 py-2 rounded text-[11px] font-bold uppercase tracking-wide hover:bg-red-50 hover:text-red-600 hover:border-red-600 transition">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            @endguest
        </div>

        <div class="flex md:hidden items-center">
            <button id="hamburger-btn" class="text-slate-800 focus:outline-none p-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 shadow-inner px-4 py-4 space-y-4">
        <div class="flex flex-column flex-col space-y-3 font-bold text-[12px] uppercase tracking-wider text-slate-600">
            <a href="/" class="hover:text-blue-600 py-1 border-b border-slate-50">Trang chủ</a>
            <a href="{{ route('combos.index') }}" class="hover:text-blue-600 py-1 border-b border-slate-50">Gói Combo</a>
            <a href="{{ route('contact') }}" class="hover:text-blue-600 py-1">Liên hệ</a>
        </div>

        <div class="pt-4 border-t border-slate-100">
            @guest
                <div class="flex flex-col space-y-2">
                    <a href="{{ route('login') }}" class="text-center text-[12px] font-bold text-slate-600 uppercase py-2.5 border border-slate-200 rounded">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="text-center bg-[#1a1a2e] text-white py-2.5 rounded text-[12px] font-black uppercase tracking-widest shadow-md">
                        Đăng ký ngay
                    </a>
                </div>
            @else
                <div class="flex flex-col space-y-3">
                    <div class="bg-blue-50 p-3 rounded-lg flex justify-between items-center">
                        <span class="text-[10px] text-slate-500 font-bold uppercase tracking-tight">Thành viên đăng nhập</span>
                        <span class="text-xs font-black text-blue-600 italic">Chào, {{ Auth::user()->name }}</span>
                    </div>

                    <a href="{{ route('booking.history') }}" 
                       class="w-100 text-center inline-flex justify-center items-center gap-2 border-2 border-slate-800 text-slate-800 py-2.5 rounded font-bold text-[11px] uppercase tracking-wide">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Lịch sử đặt tour
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="m-0 block w-full">
                        @csrf
                        <button type="submit" class="w-full border-2 border-red-500 text-red-500 py-2.5 rounded text-[11px] font-bold uppercase tracking-wide hover:bg-red-50 transition">
                            Đăng xuất hệ thống
                        </button>
                    </form>
                </div>
            @endguest
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('hamburger-btn');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', function () {
            menu.classList.toggle('hidden');
        });
    });
</script>