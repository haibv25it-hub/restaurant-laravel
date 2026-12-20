@extends('layouts.admin')
@section('title', 'Báo cáo thống kê')
@section('page_title', 'Báo cáo thống kê doanh thu')
@section('content')
<form class="d-flex gap-2 mb-4" method="GET">
    <input type="date" name="from" value="{{ $from }}" class="form-control" style="max-width:180px;">
    <input type="date" name="to" value="{{ $to }}" class="form-control" style="max-width:180px;">
    <button class="btn btn-secondary">Thống kê</button>
</form>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="fw-bold">Theo ngày</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Ngày</th><th>Số đơn</th><th>Doanh thu</th></tr></thead>
                <tbody>
                    @foreach($byDay as $row)
                        <tr><td>{{ $row->period }}</td><td>{{ $row->orders_count }}</td><td>{{ number_format($row->revenue, 0, ',', '.') }}đ</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="fw-bold">Theo danh mục</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Danh mục</th><th>Doanh thu</th></tr></thead>
                <tbody>
                    @foreach($byCategory as $row)
                        <tr><td>{{ $row->category_name }}</td><td>{{ number_format($row->revenue, 0, ',', '.') }}đ</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div></div>
    </div>
    <div class="col-12">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="fw-bold">Top 10 món theo doanh thu</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Món ăn</th><th>SL bán</th><th>Doanh thu</th></tr></thead>
                <tbody>
                    @foreach($byDish as $row)
                        <tr><td>{{ $row->dish_name }}</td><td>{{ $row->qty }}</td><td>{{ number_format($row->revenue, 0, ',', '.') }}đ</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div></div>
    </div>
</div>
@endsection