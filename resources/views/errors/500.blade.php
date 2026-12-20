@extends('layouts.app')
@section('title', '500 - Lỗi hệ thống')
@section('content')
<div class="text-center py-5">
    <h1 class="display-4 fw-bold text-secondary">500</h1>
    <p class="lead">Đã xảy ra lỗi xử lý phía máy chủ. Vui lòng thử lại sau.</p>
    <a href="{{ route('home') }}" class="btn btn-hv">Về trang chủ</a>
</div>
@endsection