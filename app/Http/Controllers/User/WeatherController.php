<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    private static $cityPresets = [
        'da lat' => ['city' => 'Đà Lạt', 'temp' => 19, 'desc' => 'Se lạnh, sương mù lãng mạn', 'icon' => '03d', 'weatherId' => 802, 'humidity' => 82, 'wind' => 10],
        'sa pa' => ['city' => 'Sa Pa', 'temp' => 15, 'desc' => 'Mát lạnh trong lành, săn mây lý tưởng', 'icon' => '04d', 'weatherId' => 803, 'humidity' => 85, 'wind' => 11],
        'sapa' => ['city' => 'Sa Pa', 'temp' => 15, 'desc' => 'Mát lạnh trong lành, săn mây lý tưởng', 'icon' => '04d', 'weatherId' => 803, 'humidity' => 85, 'wind' => 11],
        'phu quoc' => ['city' => 'Phú Quốc', 'temp' => 29, 'desc' => 'Nắng đẹp, biển xanh sóng êm', 'icon' => '01d', 'weatherId' => 800, 'humidity' => 74, 'wind' => 14],
        'da nang' => ['city' => 'Đà Nẵng', 'temp' => 27, 'desc' => 'Nắng ráo chan hòa, gió biển mát mẻ', 'icon' => '02d', 'weatherId' => 801, 'humidity' => 72, 'wind' => 15],
        'ha noi' => ['city' => 'Hà Nội', 'temp' => 24, 'desc' => 'Mát mẻ, nắng nhẹ dễ chịu', 'icon' => '02d', 'weatherId' => 801, 'humidity' => 70, 'wind' => 12],
        'ha long' => ['city' => 'Hạ Long', 'temp' => 25, 'desc' => 'Nắng dịu, mặt vịnh lặng như gương', 'icon' => '01d', 'weatherId' => 800, 'humidity' => 76, 'wind' => 13],
        'ha giang' => ['city' => 'Hà Giang', 'temp' => 18, 'desc' => 'Trời trong xanh, cảnh sắc đèo kỳ vĩ', 'icon' => '02d', 'weatherId' => 801, 'humidity' => 79, 'wind' => 9],
        'hoi an' => ['city' => 'Hội An', 'temp' => 26, 'desc' => 'Ấm áp, rực rỡ phố đèn lồng', 'icon' => '02d', 'weatherId' => 801, 'humidity' => 75, 'wind' => 12],
        'hue' => ['city' => 'Huế', 'temp' => 25, 'desc' => 'Dịu dàng mát lành, dạo sông Hương', 'icon' => '03d', 'weatherId' => 802, 'humidity' => 80, 'wind' => 11],
        'ho chi minh' => ['city' => 'TP. Hồ Chí Minh', 'temp' => 31, 'desc' => 'Nắng ấm nhiệt đới rạng rỡ', 'icon' => '01d', 'weatherId' => 800, 'humidity' => 68, 'wind' => 14],
        'sai gon' => ['city' => 'TP. Hồ Chí Minh', 'temp' => 31, 'desc' => 'Nắng ấm nhiệt đới rạng rỡ', 'icon' => '01d', 'weatherId' => 800, 'humidity' => 68, 'wind' => 14],
        'nha trang' => ['city' => 'Nha Trang', 'temp' => 28, 'desc' => 'Nắng ấm, gió biển trong lành', 'icon' => '01d', 'weatherId' => 800, 'humidity' => 73, 'wind' => 16],
        'can tho' => ['city' => 'Cần Thơ', 'temp' => 30, 'desc' => 'Nắng ấm, thích hợp tham quan sông nước', 'icon' => '02d', 'weatherId' => 801, 'humidity' => 77, 'wind' => 11],
        'ninh binh' => ['city' => 'Ninh Bình', 'temp' => 23, 'desc' => 'Mát mẻ, lý tưởng đi thuyền Tràng An', 'icon' => '02d', 'weatherId' => 801, 'humidity' => 75, 'wind' => 10],
        'quy nhon' => ['city' => 'Quy Nhơn', 'temp' => 28, 'desc' => 'Nắng đẹp, biển xanh trong vắt', 'icon' => '01d', 'weatherId' => 800, 'humidity' => 71, 'wind' => 15],
        'vung tau' => ['city' => 'Vũng Tàu', 'temp' => 29, 'desc' => 'Nắng dịu, gió biển mát rượi', 'icon' => '02d', 'weatherId' => 801, 'humidity' => 74, 'wind' => 17],
        'phan thiet' => ['city' => 'Phan Thiết', 'temp' => 30, 'desc' => 'Nắng ráo, biển xanh cát trắng', 'icon' => '01d', 'weatherId' => 800, 'humidity' => 69, 'wind' => 18],
        'mui ne' => ['city' => 'Mũi Né', 'temp' => 30, 'desc' => 'Nắng ráo, gió biển lý tưởng', 'icon' => '01d', 'weatherId' => 800, 'humidity' => 69, 'wind' => 18],
        'hai phong' => ['city' => 'Hải Phòng', 'temp' => 24, 'desc' => 'Mát mẻ, nắng nhẹ dễ chịu', 'icon' => '02d', 'weatherId' => 801, 'humidity' => 76, 'wind' => 14],
        'quang binh' => ['city' => 'Quảng Bình', 'temp' => 26, 'desc' => 'Nắng nhẹ, thuận lợi khám phá hang động', 'icon' => '02d', 'weatherId' => 801, 'humidity' => 77, 'wind' => 12],
        'phu yen' => ['city' => 'Phú Yên', 'temp' => 28, 'desc' => 'Nắng đẹp, hoa vàng trên cỏ xanh', 'icon' => '01d', 'weatherId' => 800, 'humidity' => 72, 'wind' => 15],
        'moc chau' => ['city' => 'Mộc Châu', 'temp' => 18, 'desc' => 'Se lạnh, không khí cao nguyên trong lành', 'icon' => '03d', 'weatherId' => 802, 'humidity' => 81, 'wind' => 9],
        'con dao' => ['city' => 'Côn Đảo', 'temp' => 29, 'desc' => 'Nắng ấm, biển êm nước trong', 'icon' => '01d', 'weatherId' => 800, 'humidity' => 75, 'wind' => 16],
    ];

    public static function normalizeCity($raw)
    {
        $raw = mb_strtolower(trim($raw), 'UTF-8');
        $trans = [
            'à'=>'a','á'=>'a','ả'=>'a','ã'=>'a','ạ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ẳ'=>'a','ẵ'=>'a','ặ'=>'a',
            'â'=>'a','ầ'=>'a','ấ'=>'a','ẩ'=>'a','ẫ'=>'a','ậ'=>'a','đ'=>'d',
            'è'=>'e','é'=>'e','ẻ'=>'e','ẽ'=>'e','ẹ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ể'=>'e','ễ'=>'e','ệ'=>'e',
            'ì'=>'i','í'=>'i','ỉ'=>'i','ĩ'=>'i','ị'=>'i',
            'ò'=>'o','ó'=>'o','ỏ'=>'o','õ'=>'o','ọ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ổ'=>'o','ỗ'=>'o','ộ'=>'o',
            'ơ'=>'o','ờ'=>'o','ớ'=>'o','ở'=>'o','ỡ'=>'o','ợ'=>'o',
            'ù'=>'u','ú'=>'u','ủ'=>'u','ũ'=>'u','ụ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ử'=>'u','ữ'=>'u','ự'=>'u',
            'ỳ'=>'y','ý'=>'y','ỷ'=>'y','ỹ'=>'y','ỵ'=>'y'
        ];
        return strtr($raw, $trans);
    }

    public static function getFallbackWeatherData($cityInput = 'Đà Lạt', bool $strict = false)
    {
        $normalized = self::normalizeCity($cityInput);
        $preset = null;
        if (mb_strlen($normalized) >= 2 && !preg_match('/\d/', $normalized)) {
            foreach (self::$cityPresets as $key => $val) {
                if ($normalized === $key || str_contains($normalized, $key) || (mb_strlen($normalized) >= 3 && str_contains($key, $normalized))) {
                    $preset = $val;
                    break;
                }
            }
        }

        if (! $preset) {
            if ($strict) {
                return null;
            }
            $preset = self::$cityPresets['da lat'];
        }

        $instance = new self();
        $adviceData = $instance->getAdviceScore($preset['weatherId'], $preset['temp']);

        $current = [
            'city' => $preset['city'],
            'temp' => $preset['temp'],
            'desc' => $preset['desc'],
            'icon' => $preset['icon'],
            'humidity' => $preset['humidity'] ?? 75,
            'wind' => $preset['wind'] ?? 12,
            'advice' => $adviceData['advice'],
            'scoreText' => $adviceData['scoreText'],
            'scoreBg' => $adviceData['scoreBg'],
            'scoreColor' => $adviceData['scoreColor'],
        ];

        $forecast = [];
        $icons = ['01d', '02d', '03d', '02d', '01d'];
        $descs = ['Nắng ráo', 'Nắng nhẹ', 'Nhiều mây', 'Mát mẻ', 'Quang đãng'];
        for ($i = 1; $i <= 5; $i++) {
            $date = Carbon::now()->addDays($i)->format('d/m');
            $tempDiff = ($i % 2 === 0 ? 1 : -1) * ($i % 3);
            $forecast[] = [
                'date' => $date,
                'temp' => $preset['temp'] + $tempDiff,
                'icon' => $icons[($i - 1) % count($icons)],
                'desc' => $descs[($i - 1) % count($descs)],
            ];
        }

        return [
            'current' => $current,
            'forecast' => $forecast,
        ];
    }

    public function searchAjax(Request $request)
    {
        $city = trim((string) $request->get('city', ''));
        if ($city === '' || mb_strlen($city) < 2 || preg_match('/\d/', $city)) {
            return response()->json([
                'error' => true,
                'message' => 'Địa danh không hợp lệ. Vui lòng nhập tên tỉnh hoặc thành phố (VD: Đà Lạt, Hà Nội, Phú Quốc...).',
            ], 404);
        }

        $apiKey = config('services.openweather.key');
        $normalizedCity = self::normalizeCity($city);
        $compactCity = str_replace(' ', '', $normalizedCity);

        if ($apiKey) {
            try {
                $response = null;

                // 1. Dùng Geocoding API của OpenWeatherMap để tìm chính xác tọa độ (hỗ trợ cả "hải phòng", "hà nội", "tp hcm"...)
                $geoQueries = array_unique(array_filter([
                    $city . ',VN',
                    ucwords($normalizedCity) . ',VN',
                    ucfirst($compactCity) . ',VN',
                ]));

                $lat = null;
                $lon = null;
                $resolvedName = null;

                foreach ($geoQueries as $geoQ) {
                    $geoRes = Http::timeout(5)
                        ->withOptions(['verify' => false])
                        ->get('https://api.openweathermap.org/geo/1.0/direct', [
                            'q' => $geoQ,
                            'limit' => 1,
                            'appid' => $apiKey,
                        ]);

                    if ($geoRes->successful()) {
                        $geoData = $geoRes->json();
                        if (! empty($geoData[0]['lat']) && ! empty($geoData[0]['lon'])) {
                            $lat = $geoData[0]['lat'];
                            $lon = $geoData[0]['lon'];
                            $resolvedName = $geoData[0]['local_names']['vi'] ?? ($geoData[0]['name'] ?? $city);
                            break;
                        }
                    }
                }

                if ($lat !== null && $lon !== null) {
                    $response = Http::timeout(5)
                        ->withOptions(['verify' => false])
                        ->get('https://api.openweathermap.org/data/2.5/forecast', [
                            'lat' => $lat,
                            'lon' => $lon,
                            'appid' => $apiKey,
                            'units' => 'metric',
                            'lang' => 'vi',
                        ]);
                } else {
                    // 2. Thử trực tiếp endpoint forecast với tên chuẩn hóa và tên viết liền (VD: Haiphong,VN)
                    foreach (array_unique([ucwords($normalizedCity) . ',VN', ucfirst($compactCity) . ',VN']) as $qTry) {
                        $tryRes = Http::timeout(5)
                            ->withOptions(['verify' => false])
                            ->get('https://api.openweathermap.org/data/2.5/forecast', [
                                'q' => $qTry,
                                'appid' => $apiKey,
                                'units' => 'metric',
                                'lang' => 'vi',
                            ]);
                        if ($tryRes->successful()) {
                            $response = $tryRes;
                            break;
                        }
                    }

                    if (! $response) {
                        return response()->json([
                            'error' => true,
                            'message' => "Không tìm thấy địa danh \"{$city}\". Vui lòng kiểm tra lại tên tỉnh/thành phố.",
                        ], 404);
                    }
                }

                if ($response->successful()) {
                    $data = $response->json();
                    if (! empty($data['list'][0])) {
                        $weatherId = $data['list'][0]['weather'][0]['id'];
                        $adviceData = $this->getAdviceScore($weatherId, round($data['list'][0]['main']['temp']));

                        $current = [
                            'city' => $resolvedName ?: ($data['city']['name'] ?? $city),
                            'temp' => round($data['list'][0]['main']['temp']),
                            'desc' => $data['list'][0]['weather'][0]['description'] ?? 'Mát mẻ',
                            'icon' => $data['list'][0]['weather'][0]['icon'] ?? '02d',
                            'humidity' => $data['list'][0]['main']['humidity'] ?? 75,
                            'wind' => isset($data['list'][0]['wind']['speed']) ? round($data['list'][0]['wind']['speed'] * 3.6) : 12,
                            'advice' => $adviceData['advice'],
                            'scoreText' => $adviceData['scoreText'],
                            'scoreBg' => $adviceData['scoreBg'],
                            'scoreColor' => $adviceData['scoreColor'],
                        ];

                        $forecast = collect($data['list'])
                            ->filter(fn ($item) => str_contains($item['dt_txt'], '12:00:00'))
                            ->take(5)
                            ->map(fn ($item) => [
                                'date' => Carbon::parse($item['dt_txt'])->format('d/m'),
                                'temp' => round($item['main']['temp']),
                                'icon' => $item['weather'][0]['icon'] ?? '02d',
                                'desc' => ucfirst($item['weather'][0]['description'] ?? 'Nắng ráo'),
                            ])
                            ->values();

                        if ($forecast->isNotEmpty()) {
                            return response()->json([
                                'current' => $current,
                                'forecast' => $forecast,
                            ]);
                        }
                    }
                }
            } catch (\Throwable $e) {
                // fall through to fallback
            }
        }

        $fallback = self::getFallbackWeatherData($city, true);
        if (! $fallback) {
            return response()->json([
                'error' => true,
                'message' => "Không tìm thấy địa danh \"{$city}\". Vui lòng nhập tên tỉnh/thành phố hợp lệ tại Việt Nam.",
            ], 404);
        }

        return response()->json($fallback);
    }

    public function getAdviceScore($weatherId, $temp)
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
}
