@extends('layouts.admin')
@section('title', $table->exists ? 'Sửa bàn' : 'Thêm bàn')
@section('page_title', $table->exists ? 'Sửa bàn' : 'Thêm bàn')
@section('content')
<div class="card border-0 shadow-sm col-lg-6">
    <div class="card-body">
        <form method="POST" action="{{ $table->exists ? route('admin.tables.update', $table) : route('admin.tables.store') }}">
            @csrf
            @if($table->exists) @method('PUT') @endif
            <div class="mb-3"><label class="form-label">Mã bàn *</label><input type="text" name="code" value="{{ old('code', $table->code) }}" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Tên bàn *</label><input type="text" name="name" value="{{ old('name', $table->name) }}" class="form-control" required></div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Khu vực *</label>
                    <select name="area" class="form-select">
                        @foreach(['indoor' => 'Trong nhà', 'vip' => 'Phòng VIP', 'outdoor' => 'Ngoài trời'] as $k => $v)
                            <option value="{{ $k }}" @selected(old('area', $table->area) === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sức chứa *</label>
                    <input type="number" name="capacity" value="{{ old('capacity', $table->capacity ?? 4) }}" class="form-control" min="1" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Trạng thái *</label>
                <select name="status" class="form-select">
                    @foreach(\App\Enums\TableStatus::cases() as $st)
                        <option value="{{ $st->value }}" @selected(old('status', $table->status?->value) === $st->value)>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-danger">Lưu</button>
            <a href="{{ route('admin.tables.index') }}" class="btn btn-light">Hủy</a>
        </form>
    </div>
</div>
@endsection