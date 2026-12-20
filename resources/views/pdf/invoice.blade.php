<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #f5f5f5; }
    </style>
</head>
<body>
    <h2>NHÀ HÀNG HƯƠNG VIỆT - HÓA ĐƠN BÁN HÀNG</h2>
    <p>Mã đơn: <strong>{{ $order->order_code }}</strong> | Ngày: {{ $order->created_at->format('d/m/Y H:i') }}</p>
    <p>Khách hàng: {{ $order->customer_name }} - {{ $order->customer_phone }}</p>
    <table>
        <thead><tr><th>Món ăn</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr></thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->dish_name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->unit_price, 0, ',', '.') }}đ</td>
                    <td>{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p style="margin-top:12px;">
        Tạm tính: {{ number_format($order->subtotal, 0, ',', '.') }}đ<br>
        Giảm giá: -{{ number_format($order->discount_amount, 0, ',', '.') }}đ<br>
        Phí giao hàng: {{ number_format($order->shipping_fee, 0, ',', '.') }}đ<br>
        <strong>Tổng cộng: {{ number_format($order->total_amount, 0, ',', '.') }}đ</strong>
    </p>
</body>
</html>