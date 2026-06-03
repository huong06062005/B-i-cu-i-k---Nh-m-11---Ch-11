@extends('admin.layouts.admin')

@section('title', 'QUẢN LÝ TÀI KHOẢN')

@section('admin_content')
{{-- PHẦN ĐẦU TRANG: Tự động bẻ hàng dọc trên mobile, hàng ngang trên PC --}}
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 px-2 sm:px-0">
    <div>
        <h2 class="text-xl sm:text-2xl font-black text-slate-800 uppercase tracking-tighter">Danh sách khách hàng</h2>
        <p class="text-xs sm:text-sm text-slate-500">Quản lý thông tin và phân quyền người dùng hệ thống</p>
    </div>
    <div class="w-full sm:w-auto">
        <div class="relative w-full">
            <input type="text" placeholder="Tìm kiếm email/tên..." class="w-full sm:w-64 pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all shadow-sm">
            <i class="fas fa-search absolute left-3 top-3 text-slate-400 text-xs"></i>
        </div>
    </div>
</div>

{{-- BẢNG DỮ LIỆU: Bọc lớp chống tràn màn hình điện thoại --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mx-2 sm:mx-0">
    <div class="w-full overflow-x-auto inline-block align-middle">
        <table class="w-full text-left border-collapse min-w-[750px]">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Người dùng</th>
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Liên hệ</th>
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider w-36">Vai trò</th>
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider w-36">Ngày gia nhập</th>
                    <th class="p-4 text-center text-xs font-bold text-slate-500 uppercase tracking-wider w-32">Hành động</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @foreach($users as $user)
                <tr class="hover:bg-slate-50/50 transition-colors text-sm">
                    {{-- Thông tin định danh --}}
                    <td class="p-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold border border-slate-200 mr-3 flex-shrink-0">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-bold text-slate-800">{{ $user->name }}</div>
                                <div class="text-[10px] text-blue-600 font-bold uppercase tracking-widest mt-0.5">ID: #USR-{{ $user->id }}</div>
                            </div>
                        </div>
                    </td>
                    
                    {{-- Email liên hệ --}}
                    <td class="p-4 max-w-[200px]">
                        <div class="text-slate-600 truncate" title="{{ $user->email }}">{{ $user->email }}</div>
                        <div class="text-xs text-slate-400 italic mt-0.5">Xác minh: <span class="text-green-500 font-medium">Đã kích hoạt</span></div>
                    </td>
                    
                    {{-- Phân quyền tài khoản --}}
                    <td class="p-4 whitespace-nowrap">
                        @if($user->role == 'admin')
                            <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 text-[10px] font-black uppercase border border-purple-100 shadow-sm flex items-center w-fit">
                                <i class="fas fa-user-shield mr-1.5 text-purple-500"></i> Quản trị viên
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-lg bg-slate-50 text-slate-600 text-[10px] font-black uppercase border border-slate-200 shadow-sm flex items-center w-fit">
                                <i class="fas fa-user mr-1.5 text-slate-400"></i> Khách hàng
                            </span>
                        @endif
                    </td>
                    
                    {{-- Ngày tạo account --}}
                    <td class="p-4 text-slate-500 font-medium whitespace-nowrap text-xs">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    
                    {{-- Nhóm nút thao tác chỉnh sửa/xóa --}}
                    <td class="p-4 text-center whitespace-nowrap">
                        <div class="flex justify-center items-center space-x-1.5">
                            <button class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 border border-transparent hover:border-blue-100 transition-all bg-slate-50/50 shadow-sm cursor-pointer" title="Chỉnh sửa quyền">
                                <i class="fas fa-user-edit text-xs"></i>
                            </button>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?')" class="inline m-0">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 border border-transparent hover:border-red-100 transition-all bg-slate-50/50 shadow-sm cursor-pointer" title="Xóa tài khoản">
                                    <i class="fas fa-user-minus text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- THANH PHÂN TRANG: Responsive co giãn theo màn hình điện thoại --}}
<div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs sm:text-sm text-slate-500 px-2 sm:px-0">
    <p class="text-center sm:text-left">Hiển thị tài khoản khách hàng từ 1 đến 10</p>
    <div class="flex space-x-1">
        <button class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors bg-white font-medium shadow-sm cursor-pointer">1</button>
        <button class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors bg-white font-medium shadow-sm cursor-pointer">2</button>
        <button class="px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors bg-white font-medium shadow-sm flex items-center gap-1 cursor-pointer">
            Sau <i class="fas fa-chevron-right text-[9px]"></i>
        </button>
    </div>
</div>
@endsection