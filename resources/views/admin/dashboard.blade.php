@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Tổng quan hoạt động')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Doanh thu hôm nay</div><div class="fs-4 fw-bold text-danger">{{ number_format($todayRevenue, 0, ',', '.') }}đ</div></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Doanh thu tuần này</div><div class="fs-4 fw-bold text-danger">{{ number_format($weekRevenue, 0, ',', '.') }}đ</div></div></div></div>
    <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Doanh thu tháng này</div><div class="fs-4 fw-bold text-danger">{{ number_format($monthRevenue, 0, ',', '.') }}đ</div></div></div></div>
    <div class="col-md-6"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Đơn mới chờ xác nhận</div><div class="fs-3 fw-bold">{{ $newOrdersCount }}</div></div></div></div>
    <div class="col-md-6"><div class="card border-0 shadow-sm"><div class="card-body"><div class="small text-muted">Đặt bàn chờ duyệt</div><div class="fs-3 fw-bold">{{ $pendingReservationsCount }}</div></div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="fw-bold mb-3">Doanh thu 14 ngày gần nhất</h6>
            <canvas id="revenueChart" height="110"></canvas>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h6 class="fw-bold mb-3">Top 5 món bán chạy</h6>
            <ul class="list-group list-group-flush">
                @foreach($topDishes as $d)
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <span>{{ $d->name }}</span>
                        <span class="badge bg-danger">{{ $d->sold_count }}</span>
                    </li>
                @endforeach
            </ul>
        </div></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Doanh thu (VNĐ)',
            data: @json($chartValues),
            backgroundColor: '#b91c1c'
        }]
    }
});
</script>
@endpush