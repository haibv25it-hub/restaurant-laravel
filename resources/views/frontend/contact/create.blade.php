@extends('layouts.frontend')
@section('title', 'Liên hệ - Nhà Hàng Hương Việt')
@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Liên hệ với nhà hàng</h2>
    <div class="card border-0 shadow-sm col-lg-7">
        <div class="card-body">
            <form method="POST" action="{{ route('contact.store') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Họ tên *</label><input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" class="form-control" required></div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Số điện thoại</label><input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" class="form-control"></div>
                </div>
                <div class="mb-3"><label class="form-label">Tiêu đề *</label><input type="text" name="subject" value="{{ old('subject') }}" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Nội dung *</label><textarea name="message" rows="4" class="form-control" required>{{ old('message') }}</textarea></div>
                <button class="btn btn-hv">Gửi liên hệ</button>
            </form>
        </div>
    </div>
</div>
@endsection