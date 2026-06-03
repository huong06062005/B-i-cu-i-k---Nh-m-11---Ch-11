@extends('client.layouts.master')

@section('content')
    {{-- Khối Banner Chính --}}
    <div class="relative w-full min-h-[500px] md:h-[550px] bg-cover bg-center flex flex-col justify-center items-center text-center px-4 py-12 md:py-0" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1600');">
        
        {{-- Lớp phủ mờ --}}
        <div class="absolute inset-0 bg-black/40"></div>
        
        {{-- Nội dung chữ --}}
        <div class="relative z-10 w-full mb-8 md:mb-10">
            <h1 class="text-white text-3xl sm:text-4xl md:text-5xl font-black uppercase tracking-wider mb-3 drop-shadow-lg leading-tight">
                KHÁM PHÁ THẾ GIỚI VỚI COMBO TIẾT KIỆM
            </h1>
            <p class="text-white/90 text-sm sm:text-base md:text-lg font-medium drop-shadow-md">
                Khách sạn + Máy bay + Tham quan giá tốt nhất
            </p>
        </div>

        {{-- Giao diện thanh tìm kiếm (Đã bọc Form hoạt động chính xác) --}}
        <form action="{{ route('combos.index') }}" method="GET" class="relative z-10 w-full max-w-5xl bg-white p-4 md:p-5 rounded-2xl shadow-[0_20px_60px_rgba(0,0,0,0.15)] flex flex-col md:flex-row gap-4 md:gap-0 items-stretch md:items-center">
            
            <div class="flex-1 text-left px-4 md:px-6 md:border-r border-b md:border-b-0 border-slate-100 pb-3 md:pb-0">
                <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Giá từ</label>
                <input type="number" name="price_from" value="{{ request('price_from') }}" placeholder="1000000" class="w-full focus:outline-none font-bold text-slate-700 bg-transparent">
            </div>

            <div class="flex-1 text-left px-4 md:px-6 md:border-r border-b md:border-b-0 border-slate-100 pb-3 md:pb-0">
                <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Giá đến</label>
                <input type="number" name="price_to" value="{{ request('price_to') }}" placeholder="5000000" class="w-full focus:outline-none font-bold text-slate-700 bg-transparent">
            </div>

            <div class="flex-1 text-left px-4 md:px-6 pb-3 md:pb-0">
                <label class="block text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Địa điểm</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Đà Nẵng, Huế..." class="w-full focus:outline-none font-bold text-slate-700 bg-transparent">
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 md:px-10 py-3.5 md:py-4 rounded-xl font-black text-xs md:text-sm uppercase tracking-wider transition cursor-pointer flex-shrink-0 w-full md:w-auto">
                TÌM COMBO
            </button>
        </form>
    </div>

    {{-- Khối Danh Sách Gói Combo Du Lịch --}}
    <div class="w-full bg-[#f8fafc] py-12 md:py-24">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6"> 
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-8 md:mb-12 gap-4">
                <div>
                    <h2 class="text-2xl md:text-3xl font-black text-slate-900 uppercase">Gói Combo Phổ Biến</h2>
                    <div class="h-1.5 w-16 md:w-20 bg-blue-600 mt-2 rounded-full"></div>
                </div>
                <a href="{{ route('combos.index') }}" class="text-blue-600 font-bold text-xs md:text-sm hover:underline flex-shrink-0">Xem tất cả combo →</a>
            </div>

            {{-- Lưới Grid tự động chia cột thông minh dựa trên màn hình thiết bị --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-10">
                @foreach($combos->take(6) as $combo)
                    <div class="bg-white rounded-[24px] md:rounded-[32px] overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.04)] hover:shadow-[0_20px_50px_rgba(0,0,0,0.1)] transition-all duration-500 group border border-slate-100 flex flex-col h-full">
                        
                        {{-- Phần Ảnh Đại Diện Combo --}}
                        <div class="relative h-48 sm:h-52 md:h-56 overflow-hidden bg-slate-100">
                            @php
                                $rawImage = $combo->image_url ?? ($combo->image ?? ($combo->hinh_anh ?? ''));
                                $displayImageUrl = filter_var($rawImage, FILTER_VALIDATE_URL) ? $rawImage : (empty($rawImage) ? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600' : asset($rawImage));

                                $comboNameLower = Str::lower($combo->name ?? $combo->ten_combo ?? '');
                                if (Str::contains($comboNameLower, 'cố đô huế') || (Str::contains($comboNameLower, 'huế') && Str::contains($comboNameLower, 'cổ kính'))) {
                                    $displayImageUrl = 'https://img1.kienthucvui.vn/uploads/2022/01/03/hinh-anh-co-do-hue_102215163.jpg';
                                }
                            @endphp
                            
                            <img src="{{ $displayImageUrl }}" alt="{{ $combo->name ?? $combo->ten_combo }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                            @if(($combo->is_featured ?? 0) == 1 || ($combo->noi_bat ?? 0) == 1 || ($combo->pho_bien ?? 0) == 1)
                                <div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-wider shadow-sm">
                                    BÁN CHẠY 🔥
                                </div>
                            @endif
                        </div>

                        {{-- Phần Thông Tin Chi Tiết Gói --}}
                        <div class="p-5 md:p-6 flex flex-col flex-grow">
                            <h3 class="font-extrabold text-base md:text-lg text-slate-800 mb-1.5 leading-snug group-hover:text-blue-600 transition-colors line-clamp-2 min-h-[2.5rem] md:min-h-[3rem]">
                                {{ $combo->name ?? $combo->ten_combo }}
                            </h3>
                            
                            <p class="text-[11px] text-slate-400 mb-4 line-clamp-2 italic leading-relaxed">
                                {{ $combo->mo_ta_text ?? ($combo->description ?? $combo->mo_ta) }}
                            </p>

                            <div class="mb-5">
                                @php
                                    if (isset($combo->real_price) && $combo->real_price > 0) {
                                        $currentPrice = $combo->real_price;
                                    } else {
                                        $currentPrice = $combo->total_price ?? $combo->price ?? 0;
                                    }

                                    if ($currentPrice == 0) {
                                        $currentPrice = 4500000;
                                    }

                                    $oldPrice = $combo->old_price ?? $combo->gia_cu ?? ($currentPrice * 1.25);
                                @endphp
                                
                                <div class="text-slate-400 text-[11px] md:text-xs line-through font-medium mb-0.5">
                                    {{ number_format($oldPrice, 0, ',', '.') }} VNĐ
                                </div>
                                
                                <div class="flex items-baseline gap-0.5">
                                    <span class="text-xl md:text-2xl font-black text-red-500">{{ number_format($currentPrice, 0, ',', '.') }}</span>
                                    <span class="text-[10px] md:text-xs font-bold text-red-400">VNĐ</span>
                                </div>
                            </div>

                            {{-- Cụm nút hành động --}}
                            <div class="mt-auto">
                                <div class="grid grid-cols-2 gap-2 md:gap-3">
                                    <a href="{{ route('combos.show', $item->id ?? $combo->id) }}" 
                                       class="block text-center border border-slate-800 text-slate-800 hover:bg-slate-800 hover:text-white py-2 md:py-2.5 rounded-xl font-bold transition uppercase text-[10px] md:text-xs tracking-wider cursor-pointer text-nowrap">
                                        CHI TIẾT
                                    </a>

                                    <a href="{{ route('combos.show', $item->id ?? $combo->id) }}" 
                                       class="block text-center bg-slate-800 hover:bg-slate-900 text-white py-2 md:py-2.5 border border-slate-800 rounded-xl font-bold transition uppercase text-[10px] md:text-xs tracking-wider cursor-pointer text-nowrap">
                                        ĐẶT TOUR
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection