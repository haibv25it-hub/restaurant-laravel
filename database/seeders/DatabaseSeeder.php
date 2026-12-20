<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\TableStatus;
use App\Enums\UserRole;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Dish;
use App\Models\DishImage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Table;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@huongviet.vn'],
            [
                'name' => 'Nguyễn Minh Quản Trị',
                'phone' => '0905111001',
                'role' => UserRole::Admin->value,
                'is_active' => true,
                'address' => '120 Nguyễn Văn Linh, Hải Châu, Đà Nẵng',
                'password' => Hash::make('Password@123'),
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@huongviet.vn'],
            [
                'name' => 'Trần Thu Nhân Viên',
                'phone' => '0905111002',
                'role' => UserRole::Staff->value,
                'is_active' => true,
                'address' => '45 Lê Duẩn, Hải Châu, Đà Nẵng',
                'password' => Hash::make('Password@123'),
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@huongviet.vn'],
            [
                'name' => 'Lê Hoàng Khách',
                'phone' => '0905111003',
                'role' => UserRole::Customer->value,
                'is_active' => true,
                'address' => '88 Trần Phú, Hải Châu, Đà Nẵng',
                'password' => Hash::make('Password@123'),
            ]
        );

        $categoriesData = [
            ['name' => 'Khai vị', 'description' => 'Các món khai vị thanh mát, kích thích vị giác.'],
            ['name' => 'Món chính', 'description' => 'Đặc sản truyền thống chế biến đậm đà.'],
            ['name' => 'Lẩu & Nướng', 'description' => 'Nồi lẩu nóng hổi và các món nướng than hoa.'],
            ['name' => 'Tráng miệng', 'description' => 'Chè, bánh ngọt và trái cây tươi theo mùa.'],
            ['name' => 'Đồ uống', 'description' => 'Trà thảo mộc, nước ép và đồ uống giải khát.'],
        ];

        $categories = [];
        foreach ($categoriesData as $i => $cat) {
            $categories[] = Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'image_path' => 'dishes/default-dish.jpg',
                    'is_active' => true,
                    'sort_order' => $i + 1,
                ]
            );
        }

        $dishesData = [
            // Khai vị (6 món)
            [0, 'Gỏi cuốn tôm thịt', 65000, 55000, true],
            [0, 'Chả giò hải sản', 79000, null, true],
            [0, 'Nộm hoa chuối tai heo', 75000, null, false],
            [0, 'Súp cua tóc tiên', 60000, null, false],
            [0, 'Khoai tây chiên bơ tỏi', 55000, 49000, false],
            [0, 'Bánh xèo miền Trung', 85000, null, true],
            // Món chính (8 món)
            [1, 'Cơm niêu cá kho tộ', 145000, 129000, true],
            [1, 'Gà ta nướng mật ong', 240000, null, true],
            [1, 'Bò lúc lắc khoai tây', 195000, 175000, true],
            [1, 'Sườn non rim mặn ngọt', 165000, null, false],
            [1, 'Cá lóc hấp bầu', 180000, null, false],
            [1, 'Mì Quảng tôm thịt', 75000, null, true],
            [1, 'Bún chả Hà Nội', 80000, null, false],
            [1, 'Vịt om sấu', 220000, 199000, false],
            // Lẩu & Nướng (6 món)
            [2, 'Lẩu Thái hải sản', 320000, 289000, true],
            [2, 'Lẩu riêu cua bắp bò', 295000, null, true],
            [2, 'Ba chỉ bò Mỹ nướng', 185000, null, true],
            [2, 'Tôm sú nướng muối ớt', 210000, 189000, false],
            [2, 'Mực lá nướng sa tế', 175000, null, false],
            [2, 'Nầm heo nướng chao', 155000, null, false],
            // Tráng miệng (5 món)
            [3, 'Chè khúc bạch', 45000, null, true],
            [3, 'Rau câu dừa non', 40000, null, false],
            [3, 'Bánh flan caramel', 35000, null, false],
            [3, 'Tàu hũ nước đường gừng', 38000, null, false],
            [3, 'Trái cây dĩa thập cẩm', 75000, null, false],
            // Đồ uống (5 món)
            [4, 'Trà đào cam sả', 45000, 39000, true],
            [4, 'Nước mơ ngâm', 35000, null, false],
            [4, 'Sinh tố bơ sáp', 50000, null, false],
            [4, 'Nước ép dứa bạc hà', 42000, null, false],
            [4, 'Trà sen nhãn nhục', 48000, null, false],
        ];

        $dishes = [];
        foreach ($dishesData as $idx => [$catIdx, $name, $price, $salePrice, $featured]) {
            $dish = Dish::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $categories[$catIdx]->id,
                    'name' => $name,
                    'price' => $price,
                    'sale_price' => $salePrice,
                    'description' => "Món {$name} chế biến tươi mới mỗi ngày theo công thức nhà hàng Hương Việt.",
                    'is_available' => true,
                    'is_featured' => $featured,
                    'sold_count' => rand(10, 120),
                ]
            );

            DishImage::firstOrCreate(
                ['dish_id' => $dish->id, 'is_primary' => true],
                ['image_path' => 'dishes/default-dish.jpg', 'sort_order' => 0]
            );
            $dishes[] = $dish;
        }

        // 15 bàn ăn
        $areas = ['indoor', 'vip', 'outdoor'];
        for ($i = 1; $i <= 15; $i++) {
            $area = $areas[($i - 1) % 3];
            $capacity = match ($area) {
                'vip' => ($i % 2 === 0 ? 10 : 8),
                'outdoor' => ($i % 2 === 0 ? 6 : 4),
                default => ($i % 2 === 0 ? 4 : 2),
            };

            Table::updateOrCreate(
                ['code' => sprintf('B%02d', $i)],
                [
                    'name' => "Bàn số {$i}",
                    'area' => $area,
                    'capacity' => $capacity,
                    'status' => TableStatus::Available->value,
                    'note' => $area === 'vip' ? 'Phòng riêng có máy lạnh' : null,
                ]
            );
        }

        // Voucher
        $vouchers = [
            ['HUONGVIET10', 'percent', 10, 150000, 100],
            ['GIAM50K', 'fixed', 50000, 300000, 50],
            ['FREESHIP', 'fixed', 20000, 100000, 200],
        ];
        foreach ($vouchers as [$code, $type, $value, $minOrder, $limit]) {
            Voucher::updateOrCreate(
                ['code' => $code],
                [
                    'discount_type' => $type,
                    'discount_value' => $value,
                    'min_order_amount' => $minOrder,
                    'usage_limit' => $limit,
                    'used_count' => 0,
                    'starts_at' => now()->subDays(10),
                    'expires_at' => now()->addMonths(3),
                    'is_active' => true,
                ]
            );
        }

        // Banners
        Banner::firstOrCreate(
            ['title' => 'Tinh Hoa Ẩm Thực Việt'],
            [
                'subtitle' => 'Đặt bàn nhanh chóng, giao món nóng hổi tận nơi.',
                'image_path' => 'banners/banner-1.jpg',
                'link_url' => '/thuc-don',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        // Settings
        $settings = [
            'restaurant_name' => 'Nhà Hàng Hương Việt',
            'restaurant_phone' => '0236 3888 999',
            'restaurant_address' => '120 Nguyễn Văn Linh, Hải Châu, Đà Nẵng',
            'opening_hours' => '08:00 - 22:30 (Tất cả các ngày)',
            'shipping_fee' => '20000',
            'cancel_reservation_hours' => '2',
            'bank_name' => 'MB Bank',
            'bank_account' => '0905123456',
            'bank_holder' => 'NHA HANG HUONG VIET',
        ];
        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // 20 đơn hàng mẫu
        $statuses = [
            OrderStatus::Completed,
            OrderStatus::Completed,
            OrderStatus::Shipping,
            OrderStatus::Preparing,
            OrderStatus::Confirmed,
            OrderStatus::Pending,
            OrderStatus::Cancelled,
        ];

        for ($i = 1; $i <= 20; $i++) {
            $code = sprintf('ORD-%s-%04d', now()->format('Ymd'), $i);
            if (Order::where('order_code', $code)->exists()) {
                continue;
            }

            $dish1 = $dishes[array_rand($dishes)];
            $dish2 = $dishes[array_rand($dishes)];
            $qty1 = rand(1, 3);
            $qty2 = rand(1, 2);
            $subtotal = ($dish1->effective_price * $qty1) + ($dish2->effective_price * $qty2);
            $shipping = 20000;
            $status = $statuses[$i % count($statuses)];

            $order = Order::create([
                'order_code' => $code,
                'user_id' => $customer->id,
                'order_type' => OrderType::Delivery->value,
                'payment_method' => $i % 2 === 0 ? PaymentMethod::BankTransfer->value : PaymentMethod::Cod->value,
                'payment_status' => $status === OrderStatus::Completed ? PaymentStatus::Paid->value : PaymentStatus::Unpaid->value,
                'status' => $status->value,
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'shipping_fee' => $shipping,
                'total_amount' => $subtotal + $shipping,
                'customer_name' => $customer->name,
                'customer_phone' => $customer->phone,
                'customer_email' => $customer->email,
                'shipping_address' => $customer->address,
                'note' => 'Đơn mẫu phục vụ đồ án',
                'created_at' => now()->subDays(rand(0, 90)),
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'dish_id' => $dish1->id,
                'dish_name' => $dish1->name,
                'quantity' => $qty1,
                'unit_price' => $dish1->effective_price,
                'subtotal' => $dish1->effective_price * $qty1,
            ]);
            OrderItem::create([
                'order_id' => $order->id,
                'dish_id' => $dish2->id,
                'dish_name' => $dish2->name,
                'quantity' => $qty2,
                'unit_price' => $dish2->effective_price,
                'subtotal' => $dish2->effective_price * $qty2,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'changed_by' => $staff->id,
                'from_status' => null,
                'to_status' => $status->value,
                'note' => 'Khởi tạo dữ liệu mẫu',
            ]);

            Payment::create([
                'order_id' => $order->id,
                'method' => $order->payment_method->value,
                'amount' => $order->total_amount,
                'status' => $order->payment_status === PaymentStatus::Paid ? 'paid' : 'pending',
                'transaction_ref' => 'TXN-' . strtoupper(Str::random(8)),
                'paid_at' => $order->payment_status === PaymentStatus::Paid ? now() : null,
            ]);
        }

        $this->command->info('Seeded restaurant_db thành công (Admin/Staff/Customer: Password@123).');
    }
}