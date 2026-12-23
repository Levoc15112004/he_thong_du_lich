<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AttrTour;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TourAttr;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TourDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $categories = Category::where('status', 1)
            ->whereNull('parent_id')
            ->with('children')
            ->orderByDesc('id')
            ->take(10)
            ->get();

        $notifications = Notification::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $unreadCount = Notification::where('user_id', Auth::id())
            ->where('status', 'unread')
            ->count();

        $tour = Tour::with([
            'images',
            'schedules',
            'attrTours',
            'category',
            'favoritedBy',
        ])->find($id);

        if (! $tour) {
            return redirect()->back()->with('error', 'Tour không tồn tại');
        }

        DB::table('views')->updateOrInsert(
            ['tour_id' => $id],
            [
                'view' => DB::raw('COALESCE(view,0) + 1'),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $attributesGrouped = collect();
        $attrs = AttrTour::whereIn(
            'id',
            TourAttr::where('tour_id', $tour->id)->pluck('attr_tour_id')->toArray()
        )->get(['name', 'value']);

        $attributesGrouped = $attrs->groupBy('name')->map(function ($group) {
            return $group->pluck('value')->toArray();
        });

        $transportValues = $attributesGrouped->get('transport')
            ?: $attributesGrouped->get('Phương tiện')
            ?: $attributesGrouped->get('phuong_tien')
            ?: [];

        if (empty($transportValues)) {
            $transportValues = ['Xe du lịch đời mới cao cấp', 'Máy bay & Xe đưa đón'];
        }

        $tourTypeValues = $attributesGrouped->get('tour_type')
            ?: $attributesGrouped->get('Loại tour')
            ?: $attributesGrouped->get('Khách sạn')
            ?: [];

        if (empty($tourTypeValues)) {
            $tourTypeValues = ['Khách sạn 4-5 sao cao cấp', 'Resort / Khách sạn 3 sao'];
        }

        $quantity = $tour->quantity ?? 0;

        // lấy loại tour
        $tourType = $tour->attrTours()
            ->where('name', 'tour_type')
            ->value('value');

        // Tính số lượng chỗ còn trống (Mặc định - Đã đặt trong Order)
        $booked = Order::where('tour_id', $tour->id)->sum('quantity');
        $slots = max($quantity - $booked, 0);

        $tourRelate = Tour::where('category_id', $tour->category_id)
            ->where('id', '!=', $tour->id)
            ->limit(4)
            ->get();

        $images = $tour->images ?? collect();
        $tourSchedules = $tour->schedules ?? collect();

        // Tự động bổ sung đủ số ngày lịch trình nếu tour 3-4 ngày mà DB chỉ mới có 1-2 ngày
        $expectedDays = 2;
        if (preg_match('/(\d+)\s*(ngày|n)/i', ($tour->time ?? '').' '.($tour->name ?? ''), $matches)) {
            $expectedDays = max((int) $matches[1], 2);
        }

        if ($tourSchedules->count() < $expectedDays) {
            $existingCount = $tourSchedules->count();
            $dest = $tour->end_location ?? 'Điểm đến';
            for ($d = $existingCount + 1; $d <= $expectedDays; $d++) {
                $mockDay = new \App\Models\TourSchedule();
                $mockDay->id = 9990 + $d;
                $mockDay->tour_id = $tour->id;
                $mockDay->day_number = $d;
                if ($d === $expectedDays) {
                    $mockDay->title = "Ngày {$d}: Tự do mua sắm đặc sản - Trả phòng - Tạm biệt {$dest}";
                    $mockDay->description = "Buổi Sáng: Dùng điểm tâm sáng buffet tại khách sạn, tự do dạo phố, chụp ảnh check-in và mua sắm đặc sản làm quà lưu niệm. Buổi Trưa: Làm thủ tục trả phòng, xe đưa đoàn ra sân bay/nhà xe khởi hành về lại điểm ban đầu. Kết thúc hành trình trọn vẹn và an toàn!";
                } else {
                    $mockDay->title = "Ngày {$d}: Khám phá văn hóa & Trải nghiệm sinh thái tại {$dest}";
                    $mockDay->description = "Buổi Sáng: Tham quan các danh lam thắng cảnh biểu tượng của địa phương và thưởng thức ẩm thực đặc sắc. Buổi Chiều: Tham gia các hoạt động vui chơi giải trí, tắm biển hoặc check-in ngắm hoàng hôn. Buổi Tối: Thưởng thức bữa tối ẩm thực địa phương và tự do khám phá phố đêm.";
                }
                $mockDay->image = $tour->image;
                $mockDay->location_name = $dest;
                $tourSchedules->push($mockDay);
            }
        }

        foreach ($tourSchedules as $schedule) {

            $parts = preg_split(
                '/Buổi (Sáng|Trưa|Chiều|Tối):/ui',
                $schedule->description,
                -1,
                PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY
            );

            $parsed = [];

            for ($i = 0; $i < count($parts); $i += 2) {
                $parsed[$parts[$i]] = trim($parts[$i + 1] ?? '');
            }

            $schedule->parsed = $parsed;
        }

        // dd($tourSchedules->pluck('parsed'));

        $orderIds = Order::where('tour_id', $tour->id)->pluck('id');
        $reviews = Review::whereIn('order_id', $orderIds)
            ->with('user')
            ->latest()
            ->get();

        $avgRating = Review::whereIn('order_id', $orderIds)->avg('rating');

        // Danh sách các đợt khởi hành cố định sắp tới của tour
        $startBase = $tour->start_date ? \Carbon\Carbon::parse($tour->start_date) : now()->addDays(3);
        if ($startBase->isPast()) {
            $startBase = now()->next(\Carbon\Carbon::FRIDAY);
        }

        $upcomingDates = [
            [
                'date' => $startBase->format('Y-m-d'),
                'label' => 'Đợt 1: ' . $startBase->format('d/m/Y'),
                'note' => 'Khởi hành định kỳ (Còn ' . max($slots, 1) . ' chỗ)',
            ],
            [
                'date' => $startBase->copy()->addDays(7)->format('Y-m-d'),
                'label' => 'Đợt 2: ' . $startBase->copy()->addDays(7)->format('d/m/Y'),
                'note' => 'Tuần tiếp theo (Đang nhận chỗ)',
            ],
            [
                'date' => $startBase->copy()->addDays(14)->format('Y-m-d'),
                'label' => 'Đợt 3: ' . $startBase->copy()->addDays(14)->format('d/m/Y'),
                'note' => 'Đợt 2 tuần tới (Đang nhận chỗ)',
            ],
            [
                'date' => $startBase->copy()->addDays(28)->format('Y-m-d'),
                'label' => 'Đợt 4: ' . $startBase->copy()->addDays(28)->format('d/m/Y'),
                'note' => 'Đợt tháng tới (Đặt chỗ sớm)',
            ],
        ];

        $tourWeather = \App\Http\Controllers\User\WeatherController::getFallbackWeatherData($tour->end_location ?: 'Đà Lạt');

        return view('users.tourDetail', compact(
            'tour',
            'tourWeather',
            'categories',
            'tourRelate',
            'attributesGrouped',
            'images',
            'transportValues',
            'tourTypeValues',
            'quantity',
            'slots',
            'tourSchedules',
            'reviews',
            'avgRating',
            'notifications',
            'unreadCount',
            'upcomingDates'
        ));
    }

    public function getScheduleByTour($tour_id)
    {
        $tour = Tour::with([
            'schedules' => function ($q) {
                $q->orderBy('day_number', 'asc');
            },
        ])->findOrFail($tour_id);

        $schedules = $tour->schedules;
        $destLocation = $tour->end_location ?? 'Đà Nẵng';
        $destCoords = $this->getCityCoordinates($destLocation);
        $landmarks = $this->getCityLandmarks($destLocation, $destCoords);

        // Bổ sung tọa độ địa danh thực tế chuẩn xác cho từng ngày
        if ($schedules->isEmpty()) {
            $expectedDays = 3;
            if (preg_match('/(\d+)\s*(ngày|n)/i', ($tour->time ?? '').' '.($tour->name ?? ''), $matches)) {
                $expectedDays = max((int) $matches[1], 2);
            }

            $mockSchedules = collect();
            for ($d = 1; $d <= $expectedDays; $d++) {
                $lm = $landmarks[($d - 1) % count($landmarks)];
                $mockSchedules->push((object)[
                    'id' => 9990 + $d,
                    'tour_id' => $tour->id,
                    'day_number' => $d,
                    'title' => "Ngày {$d}: Tham quan {$lm['name']}",
                    'description' => "Trải nghiệm tham quan {$lm['name']} tại {$destLocation}, thưởng thức ẩm thực bản địa và check-in các góc chụp đẹp nhất.",
                    'location_name' => $lm['name'],
                    'latitude' => $lm['lat'],
                    'longitude' => $lm['lng'],
                ]);
            }
            $schedules = $mockSchedules;
        } else {
            // Chuẩn hóa tọa độ nếu thiếu hoặc bị lệch xa điểm đến (> 1.5 độ ~ 150km)
            foreach ($schedules as $index => $sch) {
                $lm = $landmarks[$index % count($landmarks)];
                $isMissing = empty($sch->latitude) || empty($sch->longitude);
                $isTooFar = !$isMissing && (abs((float) $sch->latitude - $destCoords[0]) > 1.5 || abs((float) $sch->longitude - $destCoords[1]) > 1.5);
                if ($isMissing || $isTooFar) {
                    $sch->latitude = $lm['lat'];
                    $sch->longitude = $lm['lng'];
                    if (empty($sch->location_name)) {
                        $sch->location_name = $lm['name'];
                    }
                }
            }
        }

        return response()->json([
            'tour' => $tour,
            'schedules' => $schedules,
            'center' => [$landmarks[0]['lat'], $landmarks[0]['lng']],
        ]);
    }

    private function getCityLandmarks($cityName, $fallbackCoords)
    {
        $catalog = [
            'Phú Quốc' => [
                ['name' => 'Dinh Cậu & Chợ Đêm Phú Quốc', 'lat' => 10.2173, 'lng' => 103.9571],
                ['name' => 'Cáp Treo Hòn Thơm & Cano 4 Đảo', 'lat' => 10.0061, 'lng' => 104.0062],
                ['name' => 'Grand World & Bãi Dài Phú Quốc', 'lat' => 10.3267, 'lng' => 103.8559],
                ['name' => 'Bãi Sao Phú Quốc', 'lat' => 10.0569, 'lng' => 104.0345],
            ],
            'Đà Lạt' => [
                ['name' => 'Quảng Trường Lâm Viên & Hồ Xuân Hương', 'lat' => 11.9404, 'lng' => 108.4453],
                ['name' => 'Đồi Chè Cầu Đất Săn Mây', 'lat' => 11.8407, 'lng' => 108.5326],
                ['name' => 'Thiền Viện Trúc Lâm & Hồ Tuyền Lâm', 'lat' => 11.9036, 'lng' => 108.4357],
                ['name' => 'Thung Lũng Tình Yêu', 'lat' => 11.9772, 'lng' => 108.4487],
            ],
            'Hạ Long' => [
                ['name' => 'Cảng Tàu Du Lịch Quốc Tế Tuần Châu', 'lat' => 20.9165, 'lng' => 106.9895],
                ['name' => 'Hang Sửng Sốt - Vịnh Hạ Long', 'lat' => 20.8442, 'lng' => 107.0942],
                ['name' => 'Đảo Ti Tốp & Hang Luồn', 'lat' => 20.8588, 'lng' => 107.0811],
            ],
            'Sa Pa' => [
                ['name' => 'Nhà Thờ Đá & Quảng Trường Sa Pa', 'lat' => 22.3357, 'lng' => 103.8419],
                ['name' => 'Đỉnh Fansipan - Nóc Nhà Đông Dương', 'lat' => 22.3033, 'lng' => 103.7751],
                ['name' => 'Bản Cát Cát & Thung Lũng Mường Hoa', 'lat' => 22.3266, 'lng' => 103.8330],
            ],
            'Sapa' => [
                ['name' => 'Nhà Thờ Đá & Quảng Trường Sa Pa', 'lat' => 22.3357, 'lng' => 103.8419],
                ['name' => 'Đỉnh Fansipan - Nóc Nhà Đông Dương', 'lat' => 22.3033, 'lng' => 103.7751],
                ['name' => 'Bản Cát Cát & Thung Lũng Mường Hoa', 'lat' => 22.3266, 'lng' => 103.8330],
            ],
            'Đà Nẵng' => [
                ['name' => 'Cầu Rồng & Bãi Biển Mỹ Khê', 'lat' => 16.0611, 'lng' => 108.2275],
                ['name' => 'Sun World Bà Nà Hills & Cầu Vàng', 'lat' => 15.9977, 'lng' => 107.9881],
                ['name' => 'Bán Đảo Sơn Trà & Chùa Linh Ứng', 'lat' => 16.1003, 'lng' => 108.2775],
            ],
            'Hội An' => [
                ['name' => 'Chùa Cầu & Phố Cổ Hội An', 'lat' => 15.8770, 'lng' => 108.3261],
                ['name' => 'Rừng Dừa Bảy Mẫu Cẩm Thanh', 'lat' => 15.8749, 'lng' => 108.3746],
                ['name' => 'Bãi Biển An Bàng', 'lat' => 15.9136, 'lng' => 108.3401],
            ],
            'Nha Trang' => [
                ['name' => 'Tháp Bà Ponagar & Bãi Biển Trần Phú', 'lat' => 12.2654, 'lng' => 109.1955],
                ['name' => 'VinWonders Hòn Tre', 'lat' => 12.2233, 'lng' => 109.2422],
                ['name' => 'Đảo Hòn Mun & Lặn Ngắm San Hô', 'lat' => 12.1678, 'lng' => 109.3039],
            ],
            'Huế' => [
                ['name' => 'Đại Nội Kinh Thành Huế', 'lat' => 16.4698, 'lng' => 107.5784],
                ['name' => 'Chùa Thiên Mụ & Sông Hương', 'lat' => 16.4533, 'lng' => 107.5450],
                ['name' => 'Lăng Khải Định', 'lat' => 16.3990, 'lng' => 107.5902],
            ],
            'Hà Giang' => [
                ['name' => 'Cổng Trời Quản Bạ & Núi Đôi', 'lat' => 23.0467, 'lng' => 104.9922],
                ['name' => 'Phố Cổ Đồng Văn & Cột Cờ Lũng Cú', 'lat' => 23.2797, 'lng' => 105.3622],
                ['name' => 'Đèo Mã Pí Lèng & Sông Nho Quế', 'lat' => 23.2456, 'lng' => 105.4050],
            ],
            'Ninh Bình' => [
                ['name' => 'Quần Thể Danh Thắng Tràng An', 'lat' => 20.2506, 'lng' => 105.9378],
                ['name' => 'Hang Múa & Tam Cốc Bích Động', 'lat' => 20.2202, 'lng' => 105.9372],
                ['name' => 'Chùa Bái Đính', 'lat' => 20.2738, 'lng' => 105.8644],
            ],
        ];

        foreach ($catalog as $key => $list) {
            if (mb_stripos($cityName, $key) !== false || mb_stripos($key, $cityName) !== false) {
                return $list;
            }
        }

        return [
            ['name' => "Trung tâm {$cityName}", 'lat' => $fallbackCoords[0], 'lng' => $fallbackCoords[1]],
            ['name' => "Khu du lịch {$cityName}", 'lat' => round($fallbackCoords[0] + 0.008, 6), 'lng' => round($fallbackCoords[1] + 0.006, 6)],
            ['name' => "Điểm check-in {$cityName}", 'lat' => round($fallbackCoords[0] - 0.006, 6), 'lng' => round($fallbackCoords[1] + 0.008, 6)],
        ];
    }

    private function getCityCoordinates($cityName)
    {
        $map = [
            'Phú Quốc' => [10.2899, 103.9840],
            'Đà Lạt' => [11.9404, 108.4583],
            'Sa Pa' => [22.3364, 103.8438],
            'Sapa' => [22.3364, 103.8438],
            'Hạ Long' => [20.9501, 107.0734],
            'Đà Nẵng' => [16.0544, 108.2022],
            'Hội An' => [15.8801, 108.3380],
            'Nha Trang' => [12.2388, 109.1967],
            'Hà Giang' => [22.8233, 104.9839],
            'Ninh Bình' => [20.2506, 105.9745],
            'Huế' => [16.4637, 107.5909],
            'Quy Nhơn' => [13.7820, 109.2197],
            'Phú Yên' => [13.0882, 109.3138],
            'Côn Đảo' => [8.6835, 106.6062],
            'Cần Thơ' => [10.0452, 105.7469],
            'Phan Thiết' => [10.9333, 108.1000],
            'Mũi Né' => [10.9333, 108.1000],
            'Hà Nội' => [21.0285, 105.8542],
            'TP. Hồ Chí Minh' => [10.8231, 106.6297],
            'Sài Gòn' => [10.8231, 106.6297],
            'Buôn Ma Thuột' => [12.6675, 108.0383],
            'Mộc Châu' => [20.8441, 104.6360],
            'Cao Bằng' => [22.6667, 106.2500],
            'Vũng Tàu' => [10.3460, 107.0843],
            'An Giang' => [10.5216, 105.1259],
        ];

        foreach ($map as $key => $coords) {
            if (mb_stripos($cityName, $key) !== false || mb_stripos($key, $cityName) !== false) {
                return $coords;
            }
        }

        return [16.0544, 108.2022];
    }
}
