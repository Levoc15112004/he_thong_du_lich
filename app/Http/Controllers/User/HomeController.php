<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Artisan;


class HomeController extends Controller
{
    private function getAdviceScore($weatherId, $temp)
    {
        $advice = 'Thời tiết khá lý tưởng. Chuẩn bị trang phục năng động và thoải mái.';
        $score = '9.0 / 10 Tốt';
        $bg = 'bg-orange-100';
        $text = 'text-orange-700';

        if ($weatherId >= 200 && $weatherId < 300) {
            $advice = 'Có dông sét nguy hiểm. Tránh các hoạt động ngoài trời, cáp treo hay tắm biển. Hãy chọn áo khoác chống nước và ưu tiên điểm du lịch trong nhà.';
            $score = '2.0 / 10 Rất Xấu';
            $bg = 'bg-rose-100';
            $text = 'text-rose-700';
        } elseif ($weatherId >= 300 && $weatherId < 600) {
            $advice = 'Trời có mưa. Nhớ mang theo ô (dù), áo mưa tiện lợi và túi chống nước cho thiết bị. Có thể mix đồ vintage để sống ảo ở các quán cafe.';
            $score = '5.0 / 10 Trung Bình';
            $bg = 'bg-slate-100';
            $text = 'text-slate-700';
        } elseif ($weatherId >= 600 && $weatherId < 700) {
            $advice = 'Săn tuyết hoặc băng giá! Hãy mặc áo ấm dày, áo phao măng tô, găng tay và giày bám tuyết thật tốt.';
            $score = '7.5 / 10 Khá Tốt';
            $bg = 'bg-sky-100';
            $text = 'text-sky-700';
        } elseif ($weatherId >= 700 && $weatherId < 800) {
            $advice = 'Sương mù nhẹ hoặc mây mù giăng lối đặc trưng vùng cao. Quý khách nên chuẩn bị áo khoác mỏng, khăn choàng và chú ý tầm nhìn khi di chuyển qua các cung đèo.';
            $score = 'Khí hậu se lạnh';
            $bg = 'bg-amber-100';
            $text = 'text-amber-700';
        } elseif ($weatherId === 800) {
            if ($temp > 30) {
                $advice = 'Trời nắng ráo, trong xanh và tầm nhìn thoáng đãng. Rất thuận tiện cho các hoạt động tham quan danh thắng, tắm biển và di chuyển an toàn giữa các điểm đến.';
                $score = 'Thời tiết thuận lợi';
                $bg = 'bg-amber-100';
                $text = 'text-amber-700';
            } else {
                $advice = 'Trời quang đãng, khí hậu trong lành và thoáng mát. Thời điểm lý tưởng cho toàn bộ hành trình tham quan và trải nghiệm văn hóa bản địa.';
                $score = 'Thời tiết lý tưởng';
                $bg = 'bg-emerald-100';
                $text = 'text-emerald-700';
            }
        } elseif ($weatherId > 800) {
            $advice = 'Trời nhiều mây, tiết trời mát mẻ dễ chịu. Rất thích hợp cho các hoạt động tham quan ngoài trời, dạo bộ ngắm cảnh và trải nghiệm ẩm thực địa phương.';
            $score = 'Khí hậu mát mẻ';
            $bg = 'bg-emerald-100';
            $text = 'text-emerald-700';
        }

        return [
            'advice' => $advice,
            'scoreText' => $score,
            'scoreBg' => $bg,
            'scoreColor' => $text,
        ];
    }

    private function ensureToursSeeded()
    {
        if (Tour::where('status', 1)->count() <= 4) {
            try {
                Artisan::call('db:seed', [
                    '--class' => 'Tour200Seeder',
                    '--force' => true,
                ]);
            } catch (\Throwable $e) {
                // Silently fallback if DB is temporarily locked or slow
            }
        }

        // Tự động chuẩn hóa ảnh chính xác theo từng danh lam thắng cảnh trong cơ sở dữ liệu
        try {
            // Phú Quốc: bãi biển cát trắng làn nước lam ngọc
            Tour::where('image', 'like', '%photo-1540555700478%')
                ->update(['image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800']);

            // Hạ Long: đảo đá vôi kỳ vĩ vịnh biển
            Tour::where('end_location', 'like', '%Hạ Long%')
                ->where('image', 'like', '%photo-1559592413%')
                ->update(['image' => 'https://images.unsplash.com/photo-1528127269322-539801943592?w=800']);

            // Đà Lạt: rừng thông sương mờ cao nguyên
            Tour::where('end_location', 'like', '%Đà Lạt%')
                ->where('image', 'like', '%photo-1507525428034%')
                ->update(['image' => 'https://images.unsplash.com/photo-1472214103451-9374bd1c798e?w=800']);

            // Hà Giang: núi non đèo dốc sông Nho Quế
            Tour::where('end_location', 'like', '%Hà Giang%')
                ->where('image', 'like', '%photo-1528127269322%')
                ->update(['image' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=800']);

            // Tự động đẩy các tour có ngày khởi hành trong quá khứ sang các ngày sắp tới (1..30 ngày tới)
            $today = Carbon::today()->toDateString();
            $pastTours = Tour::where('status', 1)
                ->where(function ($q) use ($today) {
                    $q->whereNull('start_date')->orWhereDate('start_date', '<', $today);
                })
                ->get(['id']);

            foreach ($pastTours as $pt) {
                $offsetDays = ($pt->id % 30) + 1;
                Tour::where('id', $pt->id)->update([
                    'start_date' => Carbon::today()->addDays($offsetDays)->toDateString(),
                ]);
            }
        } catch (\Throwable $e) {
        }
    }


    public function index(Request $request)
    {
        if (! Session::get('viewed')) {
            Session::put('viewed', true);
            DB::table('views')->insert([
                'view' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->ensureToursSeeded();

        $userId = Auth::id();
        $notifications = $userId ? Notification::where('user_id', $userId)->orderByDesc('created_at')->take(10)->get() : collect();
        $unreadCount = $userId ? Notification::where('user_id', $userId)->where('status', 'unread')->count() : 0;

        // Lấy trực tiếp banners mới nhất mà không lọc theo status
        $banners = Banner::latest()->take(4)->get();
        $categories = Category::where('status', 1)->whereNull('parent_id')->with('children')->orderBy('id', 'asc')->take(10)->get();
        $tours = Tour::where('status', 1)->orderByDesc('id')->paginate(8);

        // Top Buy Tours
        $bookedTourIds = DB::table('orders')->pluck('tour_id')->toArray();
        $counted = array_count_values($bookedTourIds);
        arsort($counted);
        $sortedIds = array_keys($counted);
        $topBuy = collect();
        if (! empty($sortedIds)) {
            $topBuy = Tour::where('status', 1)
                ->whereIn('id', $sortedIds)
                ->orderByRaw('FIELD(id, '.implode(',', $sortedIds).')')
                ->take(5)
                ->get();
        }
        $mainTour = $topBuy->first();
        $otherTours = $topBuy->slice(1);

        // Tour theo danh mục con
        $subCategories = Category::where('status', 1)->whereNotNull('parent_id')->with('parent')->orderByDesc('id')->take(10)->get();
        $categoryId = $request->query('category');
        $tourCate = Tour::where('status', 1)
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->orderByDesc('id')
            ->paginate(4)
            ->withQueryString();

        $user = Auth::user();
        $blogs = Blog::where('status', 1)->latest()->paginate(6);
        $recentBlogs = $blogs;

        // Hot Tours tính theo views
        $hotTours = Tour::where('status', 1)
            ->withCount(['views as total_views' => function ($query) {
                $query->select(DB::raw('coalesce(sum(view), 0)'));
            }])
            ->orderByDesc('total_views')
            ->limit(8)
            ->get();

        // Điểm đến hấp dẫn
        $destinations = Tour::where('status', 1)
            ->whereNotNull('end_location')
            ->select('end_location', DB::raw('MAX(image) as image'), DB::raw('COUNT(*) as total_tours'))
            ->groupBy('end_location')
            ->orderByDesc('total_tours')
            ->limit(12)
            ->get();

        // Thời tiết OpenWeather (fallback an toàn nếu API lỗi hoặc hết quota)
        $weatherData = null;
        $forecastData = [];
        try {
            $apiKey = config('services.openweather.key');
            if ($apiKey) {
                $response = Http::timeout(5)
                    ->withOptions(['verify' => false])
                    ->get('https://api.openweathermap.org/data/2.5/forecast', [
                        'q' => 'Da Lat,VN',
                        'appid' => $apiKey,
                        'units' => 'metric',
                        'lang' => 'vi',
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (! empty($data['list'][0])) {
                        $weatherId = $data['list'][0]['weather'][0]['id'];
                        $adviceData = $this->getAdviceScore($weatherId, round($data['list'][0]['main']['temp']));

                        $weatherData = [
                            'city' => $data['city']['name'] ?? 'Đà Lạt',
                            'temp' => round($data['list'][0]['main']['temp']),
                            'desc' => $data['list'][0]['weather'][0]['description'] ?? 'Se lạnh',
                            'icon' => $data['list'][0]['weather'][0]['icon'] ?? '02d',
                            'advice' => $adviceData['advice'],
                            'scoreText' => $adviceData['scoreText'],
                            'scoreBg' => $adviceData['scoreBg'],
                            'scoreColor' => $adviceData['scoreColor'],
                        ];

                        $forecastData = collect($data['list'])
                            ->filter(fn ($item) => str_contains($item['dt_txt'], '12:00:00'))
                            ->take(5)
                            ->map(fn ($item) => [
                                'date' => Carbon::parse($item['dt_txt'])->format('d/m'),
                                'temp' => round($item['main']['temp']),
                                'icon' => $item['weather'][0]['icon'],
                            ])
                            ->values()
                            ->toArray();
                    }
                }
            }
        } catch (\Throwable $e) {
            // Không ngắt trang nếu API bên ngoài gặp lỗi kết nối
        }

        if (empty($weatherData)) {
            $defaultWeather = \App\Http\Controllers\User\WeatherController::getFallbackWeatherData('Đà Lạt');
            $weatherData = $defaultWeather['current'];
            $forecastData = $defaultWeather['forecast'];
        }

        return view('users.home', compact(
            'banners',
            'categories',
            'tours',
            'mainTour',
            'otherTours',
            'subCategories',
            'tourCate',
            'categoryId',
            'user',
            'blogs',
            'recentBlogs',
            'hotTours',
            'destinations',
            'weatherData',
            'forecastData',
            'notifications',
            'unreadCount'
        ));
    }

    public function allTours(Request $request)
    {
        $this->ensureToursSeeded();

        $categories = Category::where('status', 1)
            ->whereNull('parent_id')
            ->orderBy('id', 'asc')
            ->take(10)
            ->get();

        $allCategories = Category::where('status', 1)
            ->orderBy('name', 'asc')
            ->get();

        $destinationsList = Tour::where('status', 1)
            ->whereNotNull('end_location')
            ->where('end_location', '!=', '')
            ->distinct()
            ->orderBy('end_location', 'asc')
            ->pluck('end_location');

        $userId = Auth::id();
        $notifications = $userId ? Notification::where('user_id', $userId)->orderByDesc('created_at')->take(10)->get() : collect();
        $unreadCount = $userId ? Notification::where('user_id', $userId)->where('status', 'unread')->count() : 0;

        $keyword = trim((string) $request->query('keyword', ''));
        $categoryId = $request->query('category_id');
        $destination = $request->query('destination');
        $priceRange = $request->query('price_range');
        $startDate = $request->query('start_date');
        $sort = $request->query('sort', 'latest');

        $query = Tour::where('status', 1);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('end_location', 'like', "%{$keyword}%")
                    ->orWhere('start_location', 'like', "%{$keyword}%");
            });
        }

        if (! empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (! empty($destination)) {
            $query->where('end_location', $destination);
        }

        if (! empty($startDate)) {
            $query->whereDate('start_date', $startDate);
        }

        if (! empty($priceRange)) {
            $effectivePriceSql = 'CASE WHEN sale_price > 0 THEN sale_price ELSE price END';
            if ($priceRange === 'under_3m') {
                $query->whereRaw("{$effectivePriceSql} < ?", [3000000]);
            } elseif ($priceRange === '3m_5m') {
                $query->whereRaw("{$effectivePriceSql} BETWEEN ? AND ?", [3000000, 5000000]);
            } elseif ($priceRange === '5m_8m') {
                $query->whereRaw("{$effectivePriceSql} BETWEEN ? AND ?", [5000000, 8000000]);
            } elseif ($priceRange === 'over_8m') {
                $query->whereRaw("{$effectivePriceSql} > ?", [8000000]);
            }
        }

        if ($sort === 'price_asc') {
            $query->orderByRaw('CASE WHEN sale_price > 0 THEN sale_price ELSE price END ASC');
        } elseif ($sort === 'price_desc') {
            $query->orderByRaw('CASE WHEN sale_price > 0 THEN sale_price ELSE price END DESC');
        } else {
            $query->orderByDesc('id');
        }

        $tours = $query->paginate(12)->withQueryString();

        return view('users.tours', compact(
            'tours',
            'categories',
            'allCategories',
            'destinationsList',
            'notifications',
            'unreadCount'
        ));
    }

    public function ajax(Request $request)
    {
        $city = $request->get('city', 'Hanoi');

        $response = Http::timeout(10)
            ->get('https://api.openweathermap.org/data/2.5/forecast', [
                'q' => $city,
                'appid' => config('services.openweather.key'),
                'units' => 'metric',
                'lang' => 'vi',
            ]);

        if ($response->failed()) {
            return response()->json([
                'error' => 'Không lấy được dữ liệu thời tiết',
            ], 500);
        }

        $data = $response->json();

        return response()->json([
            'current' => [
                'city' => $data['city']['name'],
                'temp' => round($data['list'][0]['main']['temp']),
                'desc' => $data['list'][0]['weather'][0]['description'],
                'icon' => $data['list'][0]['weather'][0]['icon'],
            ],
            'forecast' => collect($data['list'])
                ->filter(fn ($item) => str_contains($item['dt_txt'], '12:00:00'))
                ->take(5)
                ->map(fn ($item) => [
                    'date' => \Carbon\Carbon::parse($item['dt_txt'])->format('d/m'),
                    'temp' => round($item['main']['temp']),
                    'icon' => $item['weather'][0]['icon'],
                ])
                ->values(),
        ]);
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($notification->status === 'unread') {
            $notification->update([
                'status' => 'read',
            ]);
        }

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back();
    }

    public function default()
    {
        $hotTours = Tour::select('tours.*', DB::raw('COALESCE(SUM(views.view), 0) as total_views'))
            ->leftJoin('views', 'tours.id', '=', 'views.tour_id')
            ->groupBy('tours.id')
            ->orderByDesc('total_views')
            ->limit(6)
            ->get();

        $destinations = Tour::select('end_location')->distinct()->limit(6)->get();

        return response()->json([
            'hotTours' => $hotTours,
            'destinations' => $destinations,
        ]);
    }

    public function search(Request $request)
    {
        $keyword = $request->keyword;

        if (! $keyword) {
            return response()->json([]);
        }

        $tours = Tour::where('name', 'like', "%$keyword%")
            ->orWhere('end_location', 'like', "%$keyword%")
            ->limit(10)
            ->get();

        return response()->json($tours);
    }

    public function searchHome(Request $request)
    {
        $this->ensureToursSeeded();

        $categories = Category::where('status', 1)
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('id', 'asc')
            ->take(10)
            ->get();

        $allCategories = Category::where('status', 1)
            ->orderBy('name', 'asc')
            ->get();

        $notifications = Notification::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $unreadCount = Notification::where('user_id', Auth::id())
            ->where('status', 'unread')
            ->count();

        $keyword = trim((string) ($request->keyword ?? $request->query('keyword', '')));
        $categoryId = $request->query('category_id', $request->category_id);
        $destination = $request->query('destination', $request->destination);
        $priceRange = $request->query('price_range', $request->price_range);
        $sort = $request->query('sort', 'latest');

        $destinationsList = Tour::where('status', 1)
            ->whereNotNull('end_location')
            ->where('end_location', '!=', '')
            ->distinct()
            ->orderBy('end_location', 'asc')
            ->pluck('end_location');

        $query = Tour::where('status', 1);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('end_location', 'like', "%{$keyword}%")
                    ->orWhere('start_location', 'like', "%{$keyword}%");
            });
        }

        if (! empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (! empty($destination)) {
            $query->where('end_location', $destination);
        }

        if (! empty($startDate)) {
            $query->whereDate('start_date', $startDate);
        }

        if (! empty($priceRange)) {
            $effectivePriceSql = 'CASE WHEN sale_price > 0 THEN sale_price ELSE price END';
            if ($priceRange === 'under_3m') {
                $query->whereRaw("{$effectivePriceSql} < ?", [3000000]);
            } elseif ($priceRange === '3m_5m') {
                $query->whereRaw("{$effectivePriceSql} BETWEEN ? AND ?", [3000000, 5000000]);
            } elseif ($priceRange === '5m_8m') {
                $query->whereRaw("{$effectivePriceSql} BETWEEN ? AND ?", [5000000, 8000000]);
            } elseif ($priceRange === 'over_8m') {
                $query->whereRaw("{$effectivePriceSql} > ?", [8000000]);
            }
        }

        if ($sort === 'price_asc') {
            $query->orderByRaw('CASE WHEN sale_price > 0 THEN sale_price ELSE price END ASC');
        } elseif ($sort === 'price_desc') {
            $query->orderByRaw('CASE WHEN sale_price > 0 THEN sale_price ELSE price END DESC');
        } else {
            $query->orderByDesc('id');
        }

        $tours = $query->paginate(12)->withQueryString();

        return view('users.searchPage', compact(
            'tours',
            'categories',
            'allCategories',
            'destinationsList',
            'notifications',
            'unreadCount',
            'keyword'
        ));
    }

    public function destination(Request $request, $location)
    {
        $this->ensureToursSeeded();

        $categories = Category::where('status', 1)
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('id', 'asc')
            ->take(10)
            ->get();

        $notifications = Notification::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $unreadCount = Notification::where('user_id', Auth::id())
            ->where('status', 'unread')
            ->count();

        $keyword = trim((string) $request->query('keyword', ''));
        $priceRange = $request->query('price_range');
        $sort = $request->query('sort', 'latest');

        $query = Tour::where('status', 1)->where('end_location', '=', $location);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('start_location', 'like', "%{$keyword}%");
            });
        }

        if (! empty($priceRange)) {
            $effectivePriceSql = 'CASE WHEN sale_price > 0 THEN sale_price ELSE price END';
            if ($priceRange === 'under_3m') {
                $query->whereRaw("{$effectivePriceSql} < ?", [3000000]);
            } elseif ($priceRange === '3m_5m') {
                $query->whereRaw("{$effectivePriceSql} BETWEEN ? AND ?", [3000000, 5000000]);
            } elseif ($priceRange === '5m_8m') {
                $query->whereRaw("{$effectivePriceSql} BETWEEN ? AND ?", [5000000, 8000000]);
            } elseif ($priceRange === 'over_8m') {
                $query->whereRaw("{$effectivePriceSql} > ?", [8000000]);
            }
        }

        if ($sort === 'price_asc') {
            $query->orderByRaw('CASE WHEN sale_price > 0 THEN sale_price ELSE price END ASC');
        } elseif ($sort === 'price_desc') {
            $query->orderByRaw('CASE WHEN sale_price > 0 THEN sale_price ELSE price END DESC');
        } else {
            $query->orderByDesc('id');
        }

        $tours = $query->paginate(12)->withQueryString();

        return view('users.destination', compact('tours', 'categories', 'notifications', 'unreadCount', 'location'));
    }

    public function TourCate(Request $request, $id)
    {
        $this->ensureToursSeeded();

        $categories = Category::where('status', 1)
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('id', 'asc')
            ->take(10)
            ->get();

        $currentCategory = Category::find($id);

        $notifications = Notification::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $unreadCount = Notification::where('user_id', Auth::id())
            ->where('status', 'unread')
            ->count();

        // Lấy danh mục con trực tiếp
        $subCategories = Category::where('status', 1)
            ->where('parent_id', $id)
            ->orderBy('name', 'asc')
            ->get();

        $categoryIds = Category::where('id', $id)
            ->orWhere('parent_id', $id)
            ->pluck('id')
            ->toArray();
        if (empty($categoryIds)) {
            $categoryIds = [$id];
        }

        $keyword = trim((string) $request->query('keyword', ''));
        $destination = $request->query('destination');
        $priceRange = $request->query('price_range');
        $sort = $request->query('sort', 'latest');
        $subCategoryId = $request->query('sub_category_id');

        $query = Tour::where('status', 1);

        if (! empty($subCategoryId)) {
            $query->where('category_id', $subCategoryId);
        } else {
            $query->whereIn('category_id', $categoryIds);
        }

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('end_location', 'like', "%{$keyword}%")
                    ->orWhere('start_location', 'like', "%{$keyword}%");
            });
        }

        if (! empty($destination)) {
            $query->where('end_location', $destination);
        }

        if (! empty($startDate)) {
            $query->whereDate('start_date', $startDate);
        }

        if (! empty($priceRange)) {
            $effectivePriceSql = 'CASE WHEN sale_price > 0 THEN sale_price ELSE price END';
            if ($priceRange === 'under_3m') {
                $query->whereRaw("{$effectivePriceSql} < ?", [3000000]);
            } elseif ($priceRange === '3m_5m') {
                $query->whereRaw("{$effectivePriceSql} BETWEEN ? AND ?", [3000000, 5000000]);
            } elseif ($priceRange === '5m_8m') {
                $query->whereRaw("{$effectivePriceSql} BETWEEN ? AND ?", [5000000, 8000000]);
            } elseif ($priceRange === 'over_8m') {
                $query->whereRaw("{$effectivePriceSql} > ?", [8000000]);
            }
        }

        if ($sort === 'price_asc') {
            $query->orderByRaw('CASE WHEN sale_price > 0 THEN sale_price ELSE price END ASC');
        } elseif ($sort === 'price_desc') {
            $query->orderByRaw('CASE WHEN sale_price > 0 THEN sale_price ELSE price END DESC');
        } else {
            $query->orderByDesc('id');
        }

        $destinationsList = Tour::where('status', 1)
            ->whereIn('category_id', $categoryIds)
            ->whereNotNull('end_location')
            ->where('end_location', '!=', '')
            ->distinct()
            ->orderBy('end_location', 'asc')
            ->pluck('end_location');

        if ($destinationsList->isEmpty()) {
            $destinationsList = Tour::where('status', 1)
                ->whereNotNull('end_location')
                ->where('end_location', '!=', '')
                ->distinct()
                ->orderBy('end_location', 'asc')
                ->pluck('end_location');
        }

        $tourCate = $query->paginate(12)->withQueryString();

        return view('users.TourCate', compact(
            'categories',
            'currentCategory',
            'subCategories',
            'tourCate',
            'id',
            'destinationsList',
            'notifications',
            'unreadCount'
        ));
    }

    public function profile($id)
    {
        if ((int) $id !== (int) Auth::id()) {
            abort(403, 'Bạn không có quyền xem hồ sơ của người dùng khác.');
        }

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

        $user = User::findOrFail(Auth::id());

        return view('users.profile', compact('user', 'categories', 'notifications', 'unreadCount'));
    }

    public function updateProfile(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $rawPhone = $request->input('phone');
        if (is_string($rawPhone)) {
            $normalized = preg_replace('/[\s.\-]+/', '', trim($rawPhone));
            $request->merge(['phone' => $normalized === '' ? null : $normalized]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['nullable', 'regex:/^(0|\+84)[0-9]{8,10}$/'],
            'address' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female,other',
            'birthday' => 'nullable|date|before:today',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'phone.regex' => 'Số điện thoại không hợp lệ. Vui lòng nhập số điện thoại Việt Nam hợp lệ (10–11 chữ số, bắt đầu bằng 0 hoặc +84).',
            'gender.in' => 'Giới tính không hợp lệ.',
            'birthday.date' => 'Ngày sinh không hợp lệ.',
            'birthday.before' => 'Ngày sinh phải trước ngày hôm nay.',
            'avatar.image' => 'Ảnh đại diện phải là tệp hình ảnh.',
            'avatar.max' => 'Ảnh đại diện không được vượt quá 2MB.',
        ]);

        $avatarPath = $user->avatar;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $filename = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move(public_path('fontend/img'), $filename);

            $avatarPath = 'fontend/img/'.$filename;
        }

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'birthday' => $validated['birthday'] ?? null,
            'avatar' => $avatarPath,
        ]);

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

    public function contact()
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

        return view('users.contact', compact('categories', 'notifications', 'unreadCount'));
    }

    public function sendConsultation(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'destination' => 'nullable|string|max:255',
            'tour_type' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:2000',
        ]);

        $targetEmail = env('ADMIN_CONSULTATION_EMAIL', '22010058@st.phenikaa-uni.edu.vn');
        $senderName = $validated['name'];
        $senderPhone = $validated['phone'];
        $senderEmail = !empty($validated['email']) ? $validated['email'] : 'Không cung cấp';
        $destination = !empty($validated['destination']) ? $validated['destination'] : (!empty($validated['tour_type']) ? $validated['tour_type'] : 'Yêu cầu tư vấn tổng quan');
        $note = !empty($validated['message']) ? $validated['message'] : 'Khách mong muốn được tư vấn lộ trình chi tiết và báo giá.';
        $subject = "[Wanderlust] Yêu cầu nhận tư vấn mới từ " . $senderName;

        $content = "=== YÊU CẦU TƯ VẤN TOUR TỪ WANDERLUST ===\n\n"
            . "• Họ và tên khách hàng: " . $senderName . "\n"
            . "• Số điện thoại / Zalo: " . $senderPhone . "\n"
            . "• Email khách hàng: " . $senderEmail . "\n"
            . "• Điểm đến / Gói quan tâm: " . $destination . "\n"
            . "• Lời nhắn / Ghi chú: " . $note . "\n"
            . "• Thời gian gửi yêu cầu: " . now()->format('d/m/Y H:i:s') . "\n\n"
            . "Hệ thống tự động chuyển tiếp từ website Wanderlust.";

        $htmlContent = "
            <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden;'>
                <div style='background: linear-gradient(135deg, #059669, #10b981); padding: 20px; text-align: center; color: white;'>
                    <h2 style='margin: 0; font-size: 20px;'>YÊU CẦU TƯ VẤN TOUR MỚI</h2>
                    <p style='margin: 5px 0 0; opacity: 0.9; font-size: 13px;'>Từ website Wanderlust</p>
                </div>
                <div style='padding: 24px;'>
                    <table style='width: 100%; border-collapse: collapse;'>
                        <tr>
                            <td style='padding: 8px 0; font-weight: bold; width: 140px; color: #64748b;'>Họ và tên:</td>
                            <td style='padding: 8px 0; font-weight: bold; color: #0f172a;'>" . htmlspecialchars($senderName) . "</td>
                        </tr>
                        <tr>
                            <td style='padding: 8px 0; font-weight: bold; color: #64748b;'>Số điện thoại:</td>
                            <td style='padding: 8px 0; color: #059669; font-weight: bold; font-size: 16px;'>" . htmlspecialchars($senderPhone) . "</td>
                        </tr>
                        <tr>
                            <td style='padding: 8px 0; font-weight: bold; color: #64748b;'>Email:</td>
                            <td style='padding: 8px 0; color: #334155;'>" . htmlspecialchars($senderEmail) . "</td>
                        </tr>
                        <tr>
                            <td style='padding: 8px 0; font-weight: bold; color: #64748b;'>Điểm đến / Gói:</td>
                            <td style='padding: 8px 0; color: #334155;'>" . htmlspecialchars($destination) . "</td>
                        </tr>
                        <tr>
                            <td style='padding: 8px 0; font-weight: bold; color: #64748b; vertical-align: top;'>Lời nhắn:</td>
                            <td style='padding: 8px 0; color: #334155;'>" . nl2br(htmlspecialchars($note)) . "</td>
                        </tr>
                        <tr>
                            <td style='padding: 8px 0; font-weight: bold; color: #64748b;'>Thời gian gửi:</td>
                            <td style='padding: 8px 0; color: #64748b; font-size: 12px;'>" . now()->format('d/m/Y H:i:s') . "</td>
                        </tr>
                    </table>
                </div>
                <div style='background: #f8fafc; padding: 12px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0;'>
                    Thông báo tự động từ hệ thống Wanderlust.
                </div>
            </div>
        ";

        $mailSuccess = false;
        $resendApiKey = env('RESEND_API_KEY');

        // Gửi qua Resend HTTP API (Port 443 HTTPS - Hoạt động hoàn hảo trên Render không bị chặn SMTP)
        if (!empty($resendApiKey)) {
            try {
                $fromEmail = env('RESEND_FROM_EMAIL', 'Wanderlust <onboarding@resend.dev>');
                $response = Http::withToken($resendApiKey)
                    ->timeout(10)
                    ->post('https://api.resend.com/emails', [
                        'from' => $fromEmail,
                        'to' => [$targetEmail],
                        'subject' => $subject,
                        'html' => $htmlContent,
                        'text' => $content,
                    ]);

                if ($response->successful()) {
                    $mailSuccess = true;
                } else {
                    \Illuminate\Support\Facades\Log::error('Resend mail error: ' . $response->body());
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Resend request exception: ' . $e->getMessage());
            }
        } else {
            // Fallback gửi qua SMTP thông thường nếu chưa set RESEND_API_KEY
            try {
                Mail::raw($content, function ($m) use ($targetEmail, $subject) {
                    $m->to($targetEmail)->subject($subject);
                });
                $mailSuccess = true;
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Send consultation mail error: ' . $e->getMessage());
            }
        }

        // Lưu thông báo cho Admin phòng khi SMTP bị lỗi mạng trên server/cloud
        try {
            $adminUsers = \App\Models\User::where('role', 'admin')->get();
            foreach ($adminUsers as $admin) {
                \App\Models\Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'Yêu cầu tư vấn tour mới',
                    'message' => "Khách hàng {$senderName} ({$senderPhone}) yêu cầu tư vấn: {$destination}. Lời nhắn: {$note}",
                    'type' => 'system',
                    'status' => 'unread',
                ]);
            }
        } catch (\Throwable $ex) {
            \Illuminate\Support\Facades\Log::warning('Create consultation notification error: ' . $ex->getMessage());
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn! Yêu cầu tư vấn đã được gửi thành công. Wanderlust sẽ liên hệ lại qua SĐT trong ít phút!',
                'mail_sent' => $mailSuccess,
            ]);
        }

        return back()->with('success', 'Cảm ơn bạn! Yêu cầu tư vấn đã được gửi thành công. Wanderlust sẽ liên hệ lại qua SĐT trong ít phút!');
    }

}
