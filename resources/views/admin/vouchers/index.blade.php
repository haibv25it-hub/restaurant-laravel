@extends('layouts.admin')
@section('title', 'Quản lý voucher')
@section('page_title', 'Quản lý voucher')
@section('content')
<div class="d-flex justify-content-end mb-3"><a href="{{ route('admin.vouchers.create') }}" class="btn btn-danger">+ Thêm voucher</a></div>
<div class="card border-0 shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-light"><tr><th>Mã</th><th>Loại</th><th>Giá trị</th><th>Đơn tối thiểu</th><th>Đã dùng</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
        <tbody>
            @foreach($vouchers as $v)
                <tr>
                    <td><strong>{{ $v->code }}</strong></td>
                    <td>{{ $v->discount_type === 'percent' ? 'Phần trăm' : 'Số tiền' }}</td>
                    <td>{{ $v->discount_type === 'percent' ? $v->discount_value . '%' : number_format($v->discount_value, 0, ',', '.') . 'đ' }}</td>
                    <td>{{ number_format($v->min_order_amount, 0, ',', '.') }}đ</td>
                    <td>{{ $v->used_count }}/{{ $v->usage_limit ?? '∞' }}</td>
                    <td><span class="badge {{ $v->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $v->is_active ? 'Hoạt động' : 'Tắt' }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.vouchers.edit', $v) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                        <form method="POST" action="{{ route('admin.vouchers.destroy', $v) }}" class="d-inline">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa voucher?')">Xóa</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $vouchers->links('pagination::bootstrap-5') }}</div>
@endsection