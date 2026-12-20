@extends('layouts.admin')
@section('title', $dish->exists ? 'Sửa món ăn' : 'Thêm món ăn')
@section('page_title', $dish->exists ? 'Sửa món ăn' : 'Thêm món ăn')
@section('content')
<div class="card border-0 shadow-sm col-lg-8">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ $dish->exists ? route('admin.dishes.update', $dish) : route('admin.dishes.store') }}">
            @csrf
            @if($dish->exists) @method('PUT') @endif
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Tên món *</label>
                    <input type="text" name="name" value="{{ old('name', $dish->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Danh mục *</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', $dish->category_id) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Giá gốc (VNĐ) *</label>
                    <input type="number" name="price" value="{{ old('price', $dish->price) }}" class="form-control @error('price') is-invalid @enderror" required>
                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Giá khuyến mãi (VNĐ)</label>
                    <input type="number" name="sale_price" value="{{ old('sale_price', $dish->sale_price) }}" class="form-control @error('sale_price') is-invalid @enderror">
                    @error('sale_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $dish->description) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Ảnh món ăn (tối đa 5 ảnh)</label>
                <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
            </div>
            <div class="d-flex gap-4 mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_available" value="1" class="form-check-input" id="dishAvail" @checked(old('is_available', $dish->exists ? $dish->is_available : true))>
                    <label class="form-check-label" for="dishAvail">Còn món</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="dishFeat" @checked(old('is_featured', $dish->is_featured))>
                    <label class="form-check-label" for="dishFeat">Món nổi bật</label>
                </div>
            </div>
            <button class="btn btn-danger">Lưu món ăn</button>
            <a href="{{ route('admin.dishes.index') }}" class="btn btn-light">Hủy</a>
        </form>
    </div>
</div>
@endsection