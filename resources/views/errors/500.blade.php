@extends('layouts.frontend')
@section('title', '500 - Lỗi hệ thống')
@section('content')
<div class="container py-5 text-center">
    <h1 class="display-1 fw-bold text-danger">500</h1>
    <h3>Đã xảy ra lỗi hệ thống</h3>
    <p class="text-muted">Vui lòng thử lại sau ít phút.</p>
    <a href="{{ url('/') }}" class="btn btn-hv mt-2">Về trang chủ</a>
</div>
@endsection