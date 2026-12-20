@extends('layouts.app')
@section('title', '403 - Không có quyền truy cập')
@section('content')
<div class="text-center py-5">
    <h1 class="display-4 fw-bold text-danger">403</h1>
    <p class="lead">Bạn không có quyền truy cập trang này.</p>
    <a href="{{ route('home') }}" class="btn btn-hv">Về trang chủ</a>
</div>
@endsection