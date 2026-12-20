@extends('layouts.admin')
@section('title', 'Quản lý bàn ăn')
@section('page_title', 'Quản lý bàn ăn')
@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.tables.create') }}" class="btn btn-danger">+ Thêm bàn</a>
</div>
<div class="card border-0 shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-light">
            <tr><th>Mã</th><th>Tên bàn</th><th>Khu vực</th><th>Sức chứa</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr>
        </thead>
        <tbody>
            @foreach($tables as $t)
                <tr>
                    <td><strong>{{ $t->code }}</strong></td>
                    <td>{{ $t->name }}</td>
                    <td>{{ strtoupper($t->area) }}</td>
                    <td>{{ $t->capacity }} người</td>
                    <td><span class="badge bg-info text-dark">{{ $t->status->label() }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.tables.edit', $t) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                        <form method="POST" action="{{ route('admin.tables.destroy', $t) }}" class="d-inline">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa bàn này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $tables->links('pagination::bootstrap-5') }}</div>
@endsection