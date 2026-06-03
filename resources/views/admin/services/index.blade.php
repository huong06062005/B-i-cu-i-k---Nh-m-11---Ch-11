@extends('admin.layouts.admin') 

@section('title', 'KHO DỊCH VỤ THÀNH PHẦN')

@section('admin_content')
{{-- PHẦN ĐẦU TRANG: Tối ưu tự bẻ dòng từ dọc sang ngang khi đổi thiết bị --}}
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 px-2 sm:px-0">
    <div>
        <h2 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tighter uppercase">Danh mục dịch vụ</h2>
        <p class="text-xs sm:text-sm text-slate-500">Quản lý các yếu tố cấu thành Combo du lịch</p>
    </div>
    <a href="{{ route('admin.services.create') }}" class="w-full sm:w-auto bg-slate-900 hover:bg-blue-600 text-white px-5 py-3 rounded-xl font-bold transition-all shadow-md flex items-center justify-center text-sm">
        <i class="fas fa-plus mr-2"></i> THÊM DỊCH VỤ
    </a>
</div>

{{-- BẢNG DỮ LIỆU: Bọc ngoài chống tràn khung viền màn hình nhỏ --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden mx-2 sm:mx-0">
    <div class="w-full overflow-x-auto inline-block align-middle">
        <table class="w-full text-left border-collapse min-w-[700px]">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider w-[80px]">Loại</th>
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Tên dịch vụ</th>
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider w-[140px]">Giá gốc</th>
                    <th class="p-4 text-xs font-bold text-slate-500 uppercase tracking-wider w-[140px]">Trạng thái</th>
                    <th class="p-4 text-center text-xs font-bold text-slate-500 uppercase tracking-wider w-[120px]">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                {{-- Kiểm tra an toàn xem biến $services có dữ liệu không trước khi lặp --}}
                @if(isset($services) && count($services) > 0)
                    @foreach($services as $sv)
                    <tr class="hover:bg-blue-50/30 transition-colors text-sm">
                        {{-- Icon loại dịch vụ --}}
                        <td class="p-4 whitespace-nowrap">
                            <span class="p-2 bg-white border border-slate-200 rounded-lg text-blue-600 inline-flex items-center justify-center w-8 h-8 shadow-sm">
                                @php
                                    $type = $sv->type ?? $sv->loai_dich_vu ?? '';
                                @endphp
                                @if($type == 'hotel') <i class="fas fa-hotel"></i>
                                @elseif($type == 'flight') <i class="fas fa-plane"></i>
                                @else <i class="fas fa-car"></i> @endif
                            </span>
                        </td>
                        
                        {{-- Tên dịch vụ và nhà cung cấp --}}
                        <td class="p-4 max-w-[240px]">
                            {{-- Tự động nhận diện cả cột name hoặc ten_dich_vu --}}
                            <div class="font-bold text-slate-800 truncate" title="{{ $sv->ten_dich_vu ?? $sv->name ?? 'Chưa xác định' }}">
                                {{ $sv->ten_dich_vu ?? $sv->name ?? 'Chưa xác định' }}
                            </div>
                            <div class="text-[10px] text-slate-400 uppercase tracking-widest mt-0.5 font-medium">
                                {{ $sv->provider ?? 'VietTravel' }}
                            </div>
                        </td>
                        
                        {{-- Giá tiền --}}
                        <td class="p-4 font-mono font-bold text-slate-700 whitespace-nowrap">
                            {{-- Tự động nhận diện cột gia_nhap, gia_tien hoặc price --}}
                            {{ number_format($sv->gia_nhap ?? $sv->gia_tien ?? $sv->price ?? 0) }}đ
                        </td>
                        
                        {{-- Trạng thái hoạt động --}}
                        <td class="p-4 whitespace-nowrap">
                            @php
                                // Mặc định nếu không có cột status thì coi như Sẵn sàng (true)
                                $status = $sv->status ?? true;
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-wide border {{ $status ? 'bg-green-50 text-green-700 border-green-100' : 'bg-red-50 text-red-700 border-red-100' }}">
                                <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $status ? 'bg-green-500' : 'bg-red-500' }}"></span>
                                {{ $status ? 'Sẵn sàng' : 'Ngưng cung cấp' }}
                            </span>
                        </td>
                        
                        {{-- Nhóm nút hành động sửa, xóa --}}
                        <td class="p-4 text-center whitespace-nowrap">
                            <div class="flex justify-center items-center space-x-1.5">
                                <a href="{{ route('admin.services.edit', $sv->id) }}" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-blue-50 text-blue-600 border border-transparent hover:border-blue-100 transition-all bg-slate-50/50 shadow-sm" title="Sửa dịch vụ">
                                    <i class="fas fa-pen-nib text-xs"></i>
                                </a>
                                <form action="{{ route('admin.services.destroy', $sv->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa dịch vụ này không?')" class="inline m-0">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-50 text-red-600 border border-transparent hover:border-red-100 transition-all bg-slate-50/50 shadow-sm cursor-pointer" title="Xóa dịch vụ">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="5" class="text-center py-14 text-slate-400 bg-white">
                            <div class="bg-slate-50 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3 border border-slate-100">
                                <i class="fas fa-folder-open text-slate-300 text-xl"></i>
                            </div>
                            <p class="text-xs font-medium px-4 max-w-sm mx-auto leading-relaxed">Chưa có dịch vụ nào trong hệ thống. Hãy bấm nút phía trên để thêm mới!</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection