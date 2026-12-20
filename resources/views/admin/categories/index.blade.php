@extends('layouts.admin')
@section('title', 'Danh mục món ăn')
@section('page_title', 'Quản lý danh mục')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm danh mục...">
        <button class="btn btn-secondary">Lọc</button>
        <a href="{{ route('admin.categories.index', ['trashed' => request('trashed') ? null : 1]) }}" class="btn btn-outline-dark">
            {{ request('trashed') ? 'Danh mục hiện hành' : 'Thùng rác' }}
        </a>
    </form>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-danger">+ Thêm danh mục</a>
</div>
<div class="card border-0 shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr><th>Tên</th><th>Slug</th><th>Số món</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
                <tr>
                    <td>{{ $cat->name }}</td>
                    <td><code>{{ $cat->slug }}</code></td>
                    <td>{{ $cat->dishes_count }}</td>
                    <td><span class="badge {{ $cat->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $cat->is_active ? 'Hiển thị' : 'Ẩn' }}</span></td>
                    <td class="text-end">
                        @if($cat->trashed())
                            <form method="POST" action="{{ route('admin.categories.restore', $cat->id) }}" class="d-inline">@csrf
                                <button class="btn btn-sm btn-success">Khôi phục</button>
                            </form>
                        @else
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="d-inline">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa danh mục này?')">Xóa</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
@endsection