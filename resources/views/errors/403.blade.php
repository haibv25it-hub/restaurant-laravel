@extends('layouts.frontend')
@section('title', '403 - Không có quyền truy cập')
@section('content')
<div class="container py-5 text-center">
    <h1 class="display-1 fw-bold text-danger">403</h1>
    <h3>Bạn không có quyền truy cập trang này</h3>
    <p class="text-muted">{{ $exception->getMessage() ?: 'Vui lòng liên hệ quản trị viên nếu đây là nhầm lẫn.' }}</p>
    <a href="{{ url('/') }}" class="btn btn-hv mt-2">Về trang chủ</a>
</div>
@endsection