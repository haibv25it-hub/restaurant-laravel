@extends('layouts.app')
@section('title', '404 - Không tìm thấy trang')
@section('content')
<div class="text-center py-5">
    <h1 class="display-4 fw-bold text-warning">404</h1>
    <p class="lead">Trang hoặc món ăn bạn tìm không tồn tại.</p>
    <a href="{{ route('menu.index') }}" class="btn btn-hv">Xem thực đơn</a>
</div>
@endsection