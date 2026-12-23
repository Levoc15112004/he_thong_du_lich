<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Tour;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CleanAndSeedDemoDataSeeder extends Seeder
{
    /**
     * Dọn dẹp dữ liệu rác (đơn hàng, thanh toán, giao dịch, đánh giá cũ),
     * tạo 4 tour nổi bật cực đẹp để trình bày, và tạo bộ đơn mẫu thực tế gồm:
     * - 1 đơn chưa thanh toán (status = 0)
     * - 1 đơn đã cọc 30% (status = 1, tải sẵn hóa đơn PDF)
     * - 1 đơn đã thanh toán đủ 100% (status = 2, tải sẵn hóa đơn PDF + có đánh giá tour)
     * - 15 đơn hoàn thành/đã thanh toán rải đều 60 ngày gần đây cho Dashboard đẹp mắt.
     */
    public function run(): void
    {
        // 1. Dọn sạch dữ liệu giao dịch / đơn hàng / đánh giá cũ (tương thích TiDB)
        Transaction::query()->delete();
        Payment::query()->delete();
        Review::query()->delete();
        Order::query()->delete();

        // 2. Lấy hoặc tạo danh mục mặc định
        $defaultCategory = Category::where('status', 1)->first();
        $categoryId = $defaultCategory ? $defaultCategory->id : 1;

        // 3. Tạo 4 tour nổi bật cực đẹp để trình bày (updateOrCreate theo tên để không bị trùng)
        $showcaseToursData = [
            [
                'name' => 'Tour Phú Quốc 3N2Đ - Nghỉ Dưỡng Resort 5 Sao & Cano 4 Đảo',
                'price' => 5490000,
                'sale_price' => 4590000,
                'time' => '3 Ngày 2 Đêm',
                'start_location' => 'Hà Nội',
                'end_location' => 'Phú Quốc',
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=1000',
                'description' => 'Trải nghiệm thiên đường đảo ngọc Phú Quốc với resort 5 sao sát biển, tour cano khám phá 4 đảo đẹp nhất (Hòn Móng Tay, Hòn Gầm Ghì, Hòn Mây Rút, Hòn Thơm), lặn ngắm san hô và ngắm hoàng hôn tại Sunset Sanato.',
                'quantity' => 30,
                'start_date' => Carbon::now()->addDays(7)->toDateString(),
            ],
            [
                'name' => 'Tour Đà Lạt 3N2Đ - Săn Mây Cầu Đất & Thành Phố Ngàn Hoa',
                'price' => 3490000,
                'sale_price' => 2890000,
                'time' => '3 Ngày 2 Đêm',
                'start_location' => 'TP. Hồ Chí Minh',
                'end_location' => 'Đà Lạt',
                'image' => 'https://images.unsplash.com/photo-1472214103451-9374bd1c798e?w=1000',
                'description' => 'Hành trình tận hưởng không khí se lạnh cao nguyên Lâm Viên: săn mây đồi chè Cầu Đất, check-in Quảng trường Lâm Viên, Thiền viện Trúc Lâm, hồ Tuyền Lâm và thưởng thức BBQ giữa rừng thông.',
                'quantity' => 35,
                'start_date' => Carbon::now()->addDays(10)->toDateString(),
            ],
            [
                'name' => 'Tour Hạ Long 2N1Đ - Du Thuyền 5 Sao & Chèo Kayak Hang Luồn',
                'price' => 4200000,
                'sale_price' => 3690000,
                'time' => '2 Ngày 1 Đêm',
                'start_location' => 'Hà Nội',
                'end_location' => 'Hạ Long',
                'image' => 'https://images.unsplash.com/photo-1528127269322-539801943592?w=1000',
                'description' => 'Nghỉ đêm trên du thuyền 5 sao sang trọng giữa kỳ quan thiên nhiên thế giới Vịnh Hạ Long, tham quan Hang Sửng Sốt, chèo kayak khám phá Hang Luồn và thưởng thức tiệc hải sản hoàng hôn trên boong tàu.',
                'quantity' => 25,
                'start_date' => Carbon::now()->addDays(5)->toDateString(),
            ],
            [
                'name' => 'Tour Sa Pa 3N2Đ - Chinh Phục Đỉnh Fansipan & Bản Cát Cát',
                'price' => 3690000,
                'sale_price' => 2990000,
                'time' => '3 Ngày 2 Đêm',
                'start_location' => 'Hà Nội',
                'end_location' => 'Sa Pa',
                'image' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=1000',
                'description' => 'Khám phá vẻ đẹp hùng vĩ vùng núi Tây Bắc: chinh phục nóc nhà Đông Dương Fansipan bằng cáp treo, dạo bước bản Cát Cát, thung lũng Mường Hoa và thưởng thức lẩu cá hồi Sa Pa chính gốc.',
                'quantity' => 30,
                'start_date' => Carbon::now()->addDays(12)->toDateString(),
            ],
        ];

        $showcaseTours = collect();
        foreach ($showcaseToursData as $td) {
            $tour = Tour::updateOrCreate(
                ['name' => $td['name']],
                array_merge($td, [
                    'category_id' => $categoryId,
                    'status' => 1,
                ])
            );
            $showcaseTours->push($tour);
        }

        // 4. Tạo khách hàng mẫu tên Việt Nam sạch đẹp
        $demoCustomers = [
            ['name' => 'Nguyễn Minh Anh', 'email' => 'minhanh.nguyen@gmail.com', 'phone' => '0912345678', 'address' => 'Cầu Giấy, Hà Nội'],
            ['name' => 'Trần Quốc Bảo', 'email' => 'quocbao.tran@gmail.com', 'phone' => '0987654321', 'address' => 'Quận 1, TP. Hồ Chí Minh'],
            ['name' => 'Lê Thảo Vy', 'email' => 'thaovy.le@gmail.com', 'phone' => '0905123456', 'address' => 'Hải Châu, Đà Nẵng'],
            ['name' => 'Phạm Đức Mạnh', 'email' => 'ducmanh.pham@gmail.com', 'phone' => '0978456123', 'address' => 'Đống Đa, Hà Nội'],
            ['name' => 'Hoàng Thu Trang', 'email' => 'thutrang.hoang@gmail.com', 'phone' => '0934567890', 'address' => 'Ngô Quyền, Hải Phòng'],
            ['name' => 'Vũ Hải Nam', 'email' => 'hainam.vu@gmail.com', 'phone' => '0965789123', 'address' => 'Quận 7, TP. Hồ Chí Minh'],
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

        // Ưu tiên gắn 3 đơn mẫu trình bày (chưa thanh toán, cọc 30%, thanh toán đủ) cho user thật đầu tiên (hoặc Minh Anh)
        $primaryUser = User::where('role', '!=', 'admin')->orderBy('id', 'asc')->first() ?? $users->first();
        $phuQuocTour = $showcaseTours[0];
        $daLatTour   = $showcaseTours[1];
        $haLongTour  = $showcaseTours[2];
        $saPaTour    = $showcaseTours[3];

        // --- TẠO RIÊNG 6 ĐÁNH GIÁ 5 SAO CHÂN THỰC CHO TOUR SA PA ---
        $sapaReviews = [
            'Chuyến đi Sa Pa 3N2Đ quá tuyệt vời! Cáp treo lên đỉnh Fansipan săn mây đẹp như mơ, hướng dẫn viên cực kỳ nhiệt tình và chụp ảnh có tâm.',
            'Gia đình mình rất thích bản Cát Cát và thung lũng Mường Hoa. Thời tiết Sa Pa se lạnh dễ chịu, ăn lẩu cá hồi nóng hổi chuẩn vị Tây Bắc.',
            'Lịch trình hợp lý, xe giường nằm cao cấp đi êm, khách sạn ngay trung tâm thị trấn Sa Pa rất tiện dạo chợ đêm. Chắc chắn sẽ quay lại!',
            'Mình đi nhóm 4 người, đặt tour qua Wanderlust rất nhanh gọn, có hóa đơn PDF rõ ràng. Đỉnh Fansipan hùng vĩ ngoài sức tưởng tượng!',
            'Dịch vụ 10 điểm! Không bị ép mua sắm, đồ ăn ngon, phòng ốc sạch đẹp view núi cực chill. Rất đáng tiền cho kỳ nghỉ cuối tuần.',
            'Lần đầu đi Sa Pa mà ưng ý đến vậy. Bạn HDV am hiểu văn hóa bản địa, giới thiệu nhiều góc check-in đẹp mê ly. Cho 5 sao!',
        ];

        foreach ($sapaReviews as $idx => $sapaComment) {
            $customer = $users[$idx % $users->count()];
            $createdAt = Carbon::now()->subDays(rand(2, 35));
            $qty = rand(1, 3);
            $totalPrice = $saPaTour->sale_price * $qty;

            $sapaOrder = Order::create([
                'user_id' => $customer->id,
                'tour_id' => $saPaTour->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone ?? '0912345678',
                'address' => $customer->address ?? 'Hà Nội',
                'note' => '[Phương tiện: Limousine VIP] Chuyến đi Sa Pa.',
                'quantity' => $qty,
                'total_price' => $totalPrice,
                'time' => $createdAt->copy()->addDays(3)->toDateString(),
                'status' => 3,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $sapaPayment = Payment::create([
                'order_id' => $sapaOrder->id,
                'amount' => $totalPrice,
                'payment_type' => 'full',
                'payment_method' => 'VietQR',
                'status' => 1,
                'payment_date' => $createdAt,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            Transaction::create([
                'payment_id' => $sapaPayment->id,
                'transaction_type' => 'credit',
                'amount' => $totalPrice,
                'transaction_code' => 'VQR' . $createdAt->format('Ymd') . 'SP0' . ($idx + 1),
                'response_data' => json_encode(['seeded' => true]),
                'status' => 'success',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            Review::create([
                'user_id' => $customer->id,
                'tour_id' => $saPaTour->id,
                'order_id' => $sapaOrder->id,
                'rating' => 5,
                'comment' => $sapaComment,
                'status' => 1,
                'created_at' => $createdAt->copy()->addDays(2),
                'updated_at' => $createdAt->copy()->addDays(2),
            ]);
        }

        // --- ĐƠN 1: CHƯA THANH TOÁN (status = 0) ---
        Order::create([
            'user_id' => $primaryUser->id,
            'tour_id' => $daLatTour->id,
            'name' => $primaryUser->name,
            'email' => $primaryUser->email,
            'phone' => $primaryUser->phone ?? '0912345678',
            'address' => $primaryUser->address ?? 'Hà Nội',
            'note' => '[Phương tiện: Máy bay khứ hồi] Đơn mẫu chưa thanh toán để demo thanh toán cọc / hủy tour.',
            'quantity' => 2,
            'total_price' => $daLatTour->sale_price * 2,
            'time' => $daLatTour->start_date,
            'status' => 0,
            'created_at' => Carbon::now()->subHours(2),
            'updated_at' => Carbon::now()->subHours(2),
        ]);

        // --- ĐƠN 2: ĐÃ CỌC 30% (status = 1, có Payment & tải được PDF hóa đơn) ---
        $depositTotal = $haLongTour->sale_price * 2;
        $depositPaid = round($depositTotal * 0.3);
        $depositOrder = Order::create([
            'user_id' => $primaryUser->id,
            'tour_id' => $haLongTour->id,
            'name' => $primaryUser->name,
            'email' => $primaryUser->email,
            'phone' => $primaryUser->phone ?? '0912345678',
            'address' => $primaryUser->address ?? 'Hà Nội',
            'note' => '[Phương tiện: Limousine VIP] Đã đặt cọc 30% qua VietQR.',
            'quantity' => 2,
            'total_price' => $depositTotal,
            'time' => $haLongTour->start_date,
            'status' => 1,
            'created_at' => Carbon::now()->subDays(1),
            'updated_at' => Carbon::now()->subDays(1),
        ]);

        $depositPayment = Payment::create([
            'order_id' => $depositOrder->id,
            'amount' => $depositPaid,
            'payment_type' => 'deposit',
            'payment_method' => 'VietQR',
            'status' => 1,
            'payment_date' => Carbon::now()->subDays(1),
        ]);

        Transaction::create([
            'payment_id' => $depositPayment->id,
            'transaction_type' => 'credit',
            'amount' => $depositPaid,
            'transaction_code' => 'VQR' . now()->format('Ymd') . 'DEP01',
            'response_data' => json_encode(['note' => 'Thanh toán cọc 30% VietQR']),
            'status' => 'success',
        ]);

        // --- ĐƠN 3: ĐÃ THANH TOÁN ĐỦ 100% (status = 2, tải sẵn PDF hóa đơn + có đánh giá tour) ---
        $fullTotal = $phuQuocTour->sale_price * 2;
        $fullOrder = Order::create([
            'user_id' => $primaryUser->id,
            'tour_id' => $phuQuocTour->id,
            'name' => $primaryUser->name,
            'email' => $primaryUser->email,
            'phone' => $primaryUser->phone ?? '0912345678',
            'address' => $primaryUser->address ?? 'Hà Nội',
            'note' => '[Phương tiện: Máy bay khứ hồi] Đã thanh toán đủ 100%, yêu cầu phòng view biển.',
            'quantity' => 2,
            'total_price' => $fullTotal,
            'time' => $phuQuocTour->start_date,
            'status' => 2,
            'created_at' => Carbon::now()->subDays(3),
            'updated_at' => Carbon::now()->subDays(3),
        ]);

        $fullPayment = Payment::create([
            'order_id' => $fullOrder->id,
            'amount' => $fullTotal,
            'payment_type' => 'full',
            'payment_method' => 'VietQR',
            'status' => 1,
            'payment_date' => Carbon::now()->subDays(3),
        ]);

        Transaction::create([
            'payment_id' => $fullPayment->id,
            'transaction_type' => 'credit',
            'amount' => $fullTotal,
            'transaction_code' => 'VQR' . now()->format('Ymd') . 'FULL01',
            'response_data' => json_encode(['note' => 'Thanh toán 100% VietQR']),
            'status' => 'success',
        ]);

        // Đánh giá trực tiếp cho Tour Phú Quốc của đơn đã thanh toán đủ
        Review::create([
            'user_id' => $primaryUser->id,
            'tour_id' => $phuQuocTour->id,
            'order_id' => $fullOrder->id,
            'rating' => 5,
            'comment' => 'Tour Phú Quốc 3N2Đ quá xuất sắc! Resort 5 sao sát biển cực đẹp, cano đi 4 đảo lặn ngắm san hô rất vui, hướng dẫn viên chụp ảnh có tâm. Thanh toán và xuất hóa đơn PDF rất nhanh gọn!',
            'status' => 1,
            'created_at' => Carbon::now()->subDays(1),
            'updated_at' => Carbon::now()->subDays(1),
        ]);

        // 5. Tạo thêm 20 đơn hoàn thành & đánh giá đẹp phủ rộng cho 4 tour nổi bật + 12 tour khác trong DB
        $extraTours = Tour::where('status', 1)
            ->whereNotIn('id', $showcaseTours->pluck('id'))
            ->orderByDesc('id')
            ->take(12)
            ->get();
        $allSeedTours = $showcaseTours->concat($extraTours)->values();

        $reviewComments = [
            'Chuyến đi quá tuyệt vời! Hướng dẫn viên nhiệt tình, lịch trình hợp lý không bị vội vàng, khách sạn sạch đẹp đúng như mô tả.',
            'Gia đình mình rất hài lòng với dịch vụ của Wanderlust. Đồ ăn ngon, xe đưa đón đúng giờ, sẽ tiếp tục đặt tour cho kỳ nghỉ tới.',
            'Trải nghiệm đáng nhớ! Cảnh đẹp ngoài sức tưởng tượng, bạn HDV chụp ảnh cực có tâm cho cả đoàn.',
            'Giá cả rất hợp lý so với chất lượng dịch vụ. Quy trình đặt tour và thanh toán VietQR nhanh gọn, rõ ràng.',
            'Tour tổ chức chuyên nghiệp, điểm tham quan chọn lọc kỹ. Mình thích nhất bữa tối hải sản tươi ngon.',
            'Lần đầu đặt tour online mà ưng ý đến vậy. Nhân viên tư vấn hỗ trợ 24/7 rất chu đáo.',
            'Lịch trình cân đối giữa tham quan và nghỉ dưỡng, không bị ép mua sắm. Rất đáng tiền!',
            'Mọi thứ đều chỉn chu từ khâu đón sân bay đến khách sạn 5 sao. Sẽ giới thiệu cho bạn bè.',
            'Điểm đến tuyệt đẹp, thời tiết thuận lợi như dự báo trên web, đồ ăn địa phương rất ngon miệng.',
            'Cực kỳ ưng ý! Vé điện tử và hóa đơn PDF xuất nhanh, minh bạch, không phát sinh chi phí ẩn.',
        ];

        $transports = ['Máy bay khứ hồi', 'Limousine VIP', 'Xe du lịch cao cấp', 'Tàu hỏa chất lượng cao'];

        for ($i = 0; $i < 20; $i++) {
            $tour = $allSeedTours[$i % $allSeedTours->count()];
            $customer = $users[$i % $users->count()];
            $qty = rand(1, 3);
            $unitPrice = ($tour->sale_price > 0) ? $tour->sale_price : $tour->price;
            $totalPrice = $unitPrice * $qty;
            $createdAt = Carbon::now()->subDays(rand(4, 55));

            $order = Order::create([
                'user_id' => $customer->id,
                'tour_id' => $tour->id,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone ?? '0912345678',
                'address' => $customer->address ?? 'Hà Nội',
                'note' => '[Phương tiện: ' . $transports[$i % count($transports)] . ']',
                'quantity' => $qty,
                'total_price' => $totalPrice,
                'time' => $createdAt->copy()->addDays(5)->toDateString(),
                'status' => 3, // Hoàn thành
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $payment = Payment::create([
                'order_id' => $order->id,
                'amount' => $totalPrice,
                'payment_type' => 'full',
                'payment_method' => 'VietQR',
                'status' => 1,
                'payment_date' => $createdAt,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            Transaction::create([
                'payment_id' => $payment->id,
                'transaction_type' => 'credit',
                'amount' => $totalPrice,
                'transaction_code' => 'VQR' . $createdAt->format('Ymd') . str_pad((string) ($i + 10), 3, '0', STR_PAD_LEFT),
                'response_data' => json_encode(['seeded' => true]),
                'status' => 'success',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            Review::create([
                'user_id' => $customer->id,
                'tour_id' => $tour->id,
                'order_id' => $order->id,
                'rating' => ($i % 4 === 0) ? 4 : 5,
                'comment' => $reviewComments[$i % count($reviewComments)],
                'status' => 1,
                'created_at' => $createdAt->copy()->addDays(2),
                'updated_at' => $createdAt->copy()->addDays(2),
            ]);
        }

        $this->command?->info('Đã tạo 4 tour nổi bật, 3 đơn trình bày (chưa thanh toán / cọc 30% / thanh toán đủ có PDF & đánh giá) và 12 đơn hoàn thành!');
    }
}
