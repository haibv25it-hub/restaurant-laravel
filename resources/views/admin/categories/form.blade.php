@extends('layouts.admin')
@section('title', $category->exists ? 'Sửa danh mục' : 'Thêm danh mục')
@section('page_title', $category->exists ? 'Sửa danh mục' : 'Thêm danh mục')
@section('content')
<div class="card border-0 shadow-sm col-lg-7">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if($category->exists) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label">Tên danh mục *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Thứ tự</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ảnh đại diện</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="catActive" @checked(old('is_active', $category->exists ? $category->is_active : true))>
                <label class="form-check-label" for="catActive">Hiển thị danh mục</label>
            </div>
            <button class="btn btn-danger">Lưu</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Hủy</a>
        </form>
    </div>
</div>
@endsection