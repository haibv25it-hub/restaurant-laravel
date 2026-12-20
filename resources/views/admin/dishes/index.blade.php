@extends('layouts.admin')
@section('title', 'Quản lý món ăn')
@section('page_title', 'Quản lý món ăn')
@section('content')
<div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
    <form class="d-flex gap-2" method="GET">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tên món...">
        <select name="category_id" class="form-select">
            <option value="">Tất cả danh mục</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-secondary">Lọc</button>
        <a href="{{ route('admin.dishes.index', ['trashed' => request('trashed') ? null : 1]) }}" class="btn btn-outline-dark">
            {{ request('trashed') ? 'Món hiện hành' : 'Thùng rác' }}
        </a>
    </form>
    <a href="{{ route('admin.dishes.create') }}" class="btn btn-danger">+ Thêm món ăn</a>
</div>
<div class="card border-0 shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr><th>Tên món</th><th>Danh mục</th><th>Giá bán</th><th>Đã bán</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr>
        </thead>
        <tbody>
            @foreach($dishes as $dish)
                <tr>
                    <td class="fw-semibold">{{ $dish->name }}</td>
                    <td>{{ $dish->category?->name }}</td>
                    <td>
                        {{ number_format($dish->effective_price, 0, ',', '.') }}đ
                        @if($dish->sale_price)<span class="badge bg-warning text-dark">KM</span>@endif
                    </td>
                    <td>{{ $dish->sold_count }}</td>
                    <td><span class="badge {{ $dish->is_available ? 'bg-success' : 'bg-secondary' }}">{{ $dish->is_available ? 'Còn món' : 'Hết món' }}</span></td>
                    <td class="text-end">
                        @if($dish->trashed())
                            <form method="POST" action="{{ route('admin.dishes.restore', $dish->id) }}" class="d-inline">@csrf
                                <button class="btn btn-sm btn-success">Khôi phục</button>
                            </form>
                        @else
                            <a href="{{ route('admin.dishes.edit', $dish) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                            <form method="POST" action="{{ route('admin.dishes.destroy', $dish) }}" class="d-inline">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa món này?')">Xóa</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $dishes->links('pagination::bootstrap-5') }}</div>
@endsection