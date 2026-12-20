@extends('layouts.frontend')
@section('title', 'Hồ sơ cá nhân')
@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Hồ sơ cá nhân</h2>
    <div class="card border-0 shadow-sm col-lg-7">
        <div class="card-body">
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PATCH')
                <div class="mb-3"><label class="form-label">Họ tên *</label><input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" value="{{ $user->email }}" class="form-control" disabled></div>
                <div class="mb-3"><label class="form-label">Số điện thoại</label><input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Địa chỉ</label><input type="text" name="address" value="{{ old('address', $user->address) }}" class="form-control"></div>
                <button class="btn btn-hv">Cập nhật hồ sơ</button>
            </form>
        </div>
    </div>
</div>
@endsection