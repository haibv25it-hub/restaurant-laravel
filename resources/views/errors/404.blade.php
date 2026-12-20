@extends('layouts.frontend')
@section('title', '404 - Không tìm thấy trang')
@section('content')
<div class="container py-5 text-center">
    <h1 class="display-1 fw-bold text-danger">404</h1>
    <h3>Không tìm thấy trang bạn yêu cầu</h3>
    <p class="text-muted">Đường dẫn có thể đã thay đổi hoặc không còn tồn tại.</p>
    <a href="{{ url('/') }}" class="btn btn-hv mt-2">Về trang chủ</a>
</div>
@endsection