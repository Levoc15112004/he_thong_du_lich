<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Tour;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CleanAndSeedDemoDataSeeder extends Seeder
{
    /**
     * Dọn dẹp toàn bộ đơn đặt tour rác (hủy, chưa thanh toán, test linh tinh),
     * giữ nguyên Admin & Tours, và tạo 18 đơn đặt tour + 15 đánh giá thực tế đẹp mắt.
     */
    public function run(): void
    {
        // 1. Dọn sạch dữ liệu giao dịch / đơn hàng / đánh giá cũ (dùng delete() để tương thích 100% với TiDB)
        Transaction::query()->delete();
        Payment::query()->delete();
        Review::query()->delete();
        Order::query()->delete();

        // 2. Tạo danh sách khách hàng mẫu tự nhiên (nếu chưa có)
        $demoCustomers = [
            ['name' => 'Nguyễn Minh Anh', 'email' => 'minhanh.nguyen@gmail.com', 'phone' => '0912345678', 'address' => 'Cầu Giấy, Hà Nội'],
            ['name' => 'Trần Quốc Bảo', 'email' => 'quocbao.tran@gmail.com', 'phone' => '0987654321', 'address' => 'Quận 1, TP. Hồ Chí Minh'],
            ['name' => 'Lê Thảo Vy', 'email' => 'thaovy.le@gmail.com', 'phone' => '0905123456', 'address' => 'Hải Châu, Đà Nẵng'],
            ['name' => 'Phạm Đức Mạnh', 'email' => 'ducmanh.pham@gmail.com', 'phone' => '0978456123', 'address' => 'Đống Đa, Hà Nội'],
            ['name' => 'Hoàng Thu Trang', 'email' => 'thutrang.hoang@gmail.com', 'phone' => '0934567890', 'address' => 'Ngô Quyền, Hải Phòng'],
            ['name' => 'Vũ Hải Nam', 'email' => 'hainam.vu@gmail.com', 'phone' => '0965789123', 'address' => 'Quận 7, TP. Hồ Chí Minh'],
            ['name' => 'Đặng Ngọc Linh', 'email' => 'ngoclinh.dang@gmail.com', 'phone' => '0945234567', 'address' => 'Thanh Xuân, Hà Nội'],
            ['name' => 'Bùi Tuấn Kiệt', 'email' => 'tuankiet.bui@gmail.com', 'phone' => '0918765432', 'address' => 'Ninh Kiều, Cần Thơ'],
        ];

        $users = collect();
        foreach ($demoCustomers as $c) {
            $user = User::firstOrCreate(
                ['email' => $c['email']],
                [
                    'name' => $c['name'],
                    'password' => Hash::make('12345678'),
                    'phone' => $c['phone'],
                    'address' => $c['address'],
                    'role' => 'user',
                    'status' => 1,
                ]
            );
            $users->push($user);
        }

        // 3. Lấy danh sách tour đang hoạt động
        $tours = Tour::where('status', 1)->inRandomOrder()->take(18)->get();
        if ($tours->isEmpty()) {
            $this->command?->warn('Chưa có tour nào trong DB. Hãy chạy Tour200Seeder trước.');
            return;
        }

        $reviewComments = [
            'Chuyến đi quá tuyệt vời! Hướng dẫn viên nhiệt tình, lịch trình hợp lý không bị vội vàng, khách sạn sạch đẹp đúng như mô tả.',
            'Gia đình mình rất hài lòng với dịch vụ của Wanderlust. Đồ ăn ngon, xe đưa đón đúng giờ, sẽ tiếp tục đặt tour cho kỳ nghỉ tới.',
            'Trải nghiệm đáng nhớ! Cảnh đẹp ngoài sức tưởng tượng, bạn HDV chụp ảnh cực có tâm cho cả đoàn.',
            'Giá cả rất hợp lý so với chất lượng dịch vụ. Quy trình đặt tour và thanh toán VietQR nhanh gọn, rõ ràng.',
            'Tour tổ chức chuyên nghiệp, điểm tham quan chọn lọc kỹ. Mình thích nhất bữa tối hải sản tươi ngon.',
            'Lần đầu đặt tour online mà ưng ý đến vậy. Nhân viên tư vấn hỗ trợ 24/7 rất chu đáo.',
            'Lịch trình cân đối giữa tham quan và nghỉ dưỡng, không bị ép mua sắm. Rất đáng tiền!',
            'Mọi thứ đều chỉn chu từ khâu đón sân bay đến khách sạn 4 sao. Sẽ giới thiệu cho bạn bè.',
            'Cảnh sắc tuyệt đẹp, thời tiết thuận lợi, hướng dẫn viên kiến thức sâu rộng và vui tính.',
            'Rất hài lòng! Vé điện tử và hóa đơn gửi đầy đủ, minh bạch, không phát sinh chi phí ẩn.',
        ];

        $transports = ['Máy bay khứ hồi', 'Xe du lịch giường nằm cao cấp', 'Limousine VIP', 'Tàu hỏa chất lượng cao'];

        // 4. Tạo 18 đơn đặt tour sạch đẹp rải đều 60 ngày gần đây
        for ($i = 0; $i < 18; $i++) {
            $tour = $tours[$i % $tours->count()];
            $customer = $users[$i % $users->count()];
            $qty = rand(1, 4);
            $unitPrice = ($tour->sale_price > 0) ? $tour->sale_price : $tour->price;
            $totalPrice = $unitPrice * $qty;

            // 12 đơn hoàn thành / đã thanh toán đủ (status 2 hoặc 3), 6 đơn đã cọc 30% (status 1)
            $status = ($i < 10) ? 3 : (($i < 14) ? 2 : 1);
            $createdAt = Carbon::now()->subDays(rand(1, 55));
            $departureDate = $status === 3
                ? $createdAt->copy()->addDays(rand(3, 10))->toDateString()
                : Carbon::now()->addDays(rand(5, 25))->toDateString();

            $order = Order::create([
                'user_id' => $customer->id,
                'tour_id' => $tour->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone ?? '0912345678',
                'address' => $customer->address ?? 'Hà Nội',
                'note' => '[Phương tiện: ' . $transports[$i % count($transports)] . '] Yêu cầu phòng view đẹp.',
                'quantity' => $qty,
                'total_price' => $totalPrice,
                'time' => $departureDate,
                'status' => $status,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $paidAmount = ($status === 1) ? round($totalPrice * 0.3) : $totalPrice;

            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $paidAmount,
                'payment_type' => ($status === 1) ? 'deposit' : 'full',
                'payment_method' => 'VietQR',
                'status' => 1,
                'payment_date' => $createdAt,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            Transaction::create([
                'payment_id' => $payment->id,
                'transaction_type' => 'credit',
                'amount' => $paidAmount,
                'transaction_code' => 'VQR' . $createdAt->format('Ymd') . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'response_data' => json_encode(['seeded' => true]),
                'status' => 'success',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // 5. Tạo 15 đánh giá tự nhiên cho các đơn đã thanh toán / hoàn thành
            if ($i < 15) {
                Review::create([
                    'user_id' => $customer->id,
                    'tour_id' => $tour->id,
                    'order_id' => $order->id,
                    'rating' => ($i % 5 === 0) ? 4 : 5,
                    'comment' => $reviewComments[$i % count($reviewComments)],
                    'status' => 1,
                    'created_at' => $createdAt->copy()->addDays(2),
                    'updated_at' => $createdAt->copy()->addDays(2),
                ]);
            }
        }

        $this->command?->info('Đã dọn dẹp dữ liệu rác và tạo 18 đơn đặt tour + 15 đánh giá mẫu thành công!');
    }
}
