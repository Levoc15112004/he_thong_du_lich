<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Tour;
use App\Models\TourSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    /**
     * Handle incoming chat requests from user interface.
     */
    public function chat(Request $request)
    {
        $message = trim($request->input("message", ""));

        if (!$message) {
            return response()->json([
                "reply" => "Chào bạn! Bạn cần Chuyên viên tư vấn tư vấn tour du lịch nào hôm nay ạ?",
                "message" => "Chào bạn! Bạn cần Chuyên viên tư vấn tư vấn tour du lịch nào hôm nay ạ?",
            ]);
        }

        $session = $this->getOrCreateSession();
        $this->saveUserMessage($session->id, $message);

        $reply = null;

        // 1. Thử gọi Google Gemini API (Miễn phí 100% nếu có GEMINI_API_KEY trong .env)
        $geminiKey = env("GEMINI_API_KEY") ?: config("services.gemini.key");
        if (!empty($geminiKey)) {
            $reply = $this->callGeminiAPI($message, $session->id, $geminiKey);
        }

        // 2. Thử gọi Groq Cloud API (Miễn phí nếu có GROQ_API_KEY trong .env)
        if (!$reply) {
            $groqKey = env("GROQ_API_KEY") ?: config("services.groq.key");
            if (!empty($groqKey)) {
                $reply = $this->callGroqAPI($message, $session->id, $groqKey);
            }
        }

        // 3. Fallback: Bộ máy tư vấn thông minh tích hợp sẵn (100% Free, tra cứu trực tiếp Tour DB, không cần API Key)
        if (!$reply) {
            $reply = $this->smartFallbackReply($message, $session->id);
        }

        $this->saveBotMessage($session->id, $reply);

        return response()->json([
            "status" => "success",
            "reply" => $reply,
            "message" => $reply,
        ]);
    }

    /**
     * Server-Sent Events stream support
     */
    public function chatStream(Request $request)
    {
        $message = trim($request->input("message", ""));

        if (!$message) {
            return response('data: {"content": "Chào bạn! Bạn muốn mình tư vấn tour nào ạ?"}' . "\n\n", 200, [
                "Content-Type" => "text/event-stream",
                "Cache-Control" => "no-cache",
                "Connection" => "keep-alive",
            ]);
        }

        $session = $this->getOrCreateSession();
        $this->saveUserMessage($session->id, $message);

        $reply = $this->smartFallbackReply($message, $session->id);
        $this->saveBotMessage($session->id, $reply);

        return response()->stream(function () use ($reply) {
            $words = explode(" ", $reply);
            $chunk = "";
            foreach ($words as $index => $w) {
                $chunk .= ($index > 0 ? " " : "") . $w;
                if ($index % 4 === 0 || $index === count($words) - 1) {
                    echo "data: " . json_encode(["content" => $chunk]) . "\n\n";
                    $chunk = "";
                    if (ob_get_level() > 0) ob_flush();
                    flush();
                    usleep(30000);
                }
            }
            echo "data: " . json_encode(["content" => "[DONE]"]) . "\n\n";
            if (ob_get_level() > 0) ob_flush();
            flush();
        }, 200, [
            "Content-Type" => "text/event-stream",
            "Cache-Control" => "no-cache",
            "Connection" => "keep-alive",
            "X-Accel-Buffering" => "no",
        ]);
    }

    /**
     * Lấy lịch sử hội thoại
     */
    public function history()
    {
        $session = $this->getOrCreateSession();

        $messages = ChatMessage::where("session_id", $session->id)
            ->orderBy("id", "asc")
            ->get()
            ->map(fn ($m) => [
                "role" => $m->sender_type,
                "message" => $m->message,
            ]);

        return response()->json([
            "status" => "success",
            "history" => $messages,
            "messages" => $messages,
        ]);
    }

    /**
     * Tích hợp Google Gemini (Hoàn toàn MIỄN PHÍ qua Google AI Studio: 15 req/phút, 1.500 req/ngày, 0đ không cần thẻ visa)
     */
    private function callGeminiAPI($userMessage, $sessionId, $apiKey)
    {
        try {
            $context = $this->buildTourContext();
            $recentHistory = $this->getRecentHistoryFromDB($sessionId);

            $systemPrompt = "Bạn là chuyên viên tư vấn lữ hành của công ty du lịch Wanderlust Travel Vietnam.\n"
                . "Mục tiêu: Tư vấn lịch trình và dịch vụ du lịch chuyên nghiệp, lịch sự, xưng 'em' hoặc 'Wanderlust' và gọi khách là 'Quý khách' hoặc 'Anh/Chị'. Tuyệt đối không tự xưng là AI, bot hay người máy.\n"
                . "QUY TẮC:\n"
                . "- Dựa vào danh sách tour thực tế dưới đây để cung cấp tên tour, giá vé, thời gian, điểm đến chính xác.\n"
                . "- Nếu khách hỏi tour không có trong danh sách, giải thích khéo léo và gợi ý tour tương đương.\n"
                . "- Hotline: 1900 888 999 | Email tư vấn: hello@wanderlust.vn | Hỗ trợ đặt tour và thanh toán chuyển khoản VietQR, PayPal hoặc tiền mặt tại văn phòng.\n"
                . "- Trả lời ngắn gọn, nhã nhặn, tôn trọng khách hàng, dùng định dạng **in đậm** cho tên tour và giá vé. Gợi ý hỗ trợ giữ chỗ và báo giá chi tiết. ĐẶC BIỆT: Khi giới thiệu bất kỳ tour nào, BẮT BUỘC phải đính kèm đường link dẫn đến chi tiết tour theo đúng cấu trúc Markdown: [Xem chi tiết & Đặt vé](ĐƯỜNG_LINK_CỦA_TOUR) để khách hàng có thể bấm trực tiếp vào trang tour.\n\n"
                . "DANH SÁCH TOUR HIỆN CÓ:\n" . $context . "\n\n"
                . "LỊCH SỬ TRAO ĐỔI:\n" . $recentHistory . "\n\n"
                . "KHÁCH HỎI: " . $userMessage;

            $freeModels = ["gemini-1.5-flash", "gemini-2.0-flash", "gemini-1.5-flash-latest"];

            foreach ($freeModels as $model) {
                $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($apiKey);

                $res = Http::timeout(8)->post($endpoint, [
                    "contents" => [
                        [
                            "parts" => [
                                ["text" => $systemPrompt]
                            ]
                        ]
                    ],
                    "generationConfig" => [
                        "temperature" => 0.7,
                        "maxOutputTokens" => 600,
                    ]
                ]);

                if ($res->successful()) {
                    $data = $res->json();
                    $text = $data["candidates"][0]["content"]["parts"][0]["text"] ?? null;
                    if (!empty($text)) {
                        return trim($text);
                    }
                } else {
                    Log::warning("Gemini model {$model} returned status {$res->status()}: {$res->body()}");
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Gemini API call failed: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Tích hợp Groq API (Free Tier qua console.groq.com)
     */
    private function callGroqAPI($userMessage, $sessionId, $apiKey)
    {
        try {
            $context = $this->buildTourContext();
            $recentHistory = $this->getRecentHistoryFromDB($sessionId);

            $systemPrompt = "Bạn là Chuyên viên tư vấn - Trợ lý du lịch của Wanderlust. Xưng 'mình', gọi 'bạn'. Tư vấn tour ngắn gọn, hấp dẫn dựa trên danh sách tour sau:\n"
                . $context . "\n"
                . "Hotline: 1900 888 999 | Email: hello@wanderlust.vn.\n"
                . "Lịch sử trò chuyện gần nhất:\n" . $recentHistory;

            $endpoint = "https://api.groq.com/openai/v1/chat/completions";
            $models = ["qwen/qwen3.8-27b", "openai/gpt-oss-120b", "llama-3.3-70b-versatile"];

            foreach ($models as $model) {
                $res = Http::timeout(10)->withToken($apiKey)->post($endpoint, [
                    "model" => $model,
                    "messages" => [
                        ["role" => "system", "content" => $systemPrompt],
                        ["role" => "user", "content" => $userMessage],
                    ],
                    "temperature" => 0.7,
                    "max_tokens" => 500,
                ]);

                if ($res->successful()) {
                    $data = $res->json();
                    $text = $data["choices"][0]["message"]["content"] ?? null;
                    if (!empty($text)) {
                        return trim($text);
                    }
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Groq API call failed: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Bộ máy tư vấn thông minh Local (Hoàn toàn Miễn phí, 100% Offline, không phụ thuộc API key ngoài)
     */
    private function smartFallbackReply($rawMessage, $sessionId = null)
    {
        $normalized = $this->removeAccents($rawMessage);

        // 1. Chào hỏi
        if (preg_match("/\\b(chao|hi|hello|alo|xin chao|helo|hey|tro ly|bot|wanderbot)\\b/i", $normalized)) {
            return "Chào bạn! 👋 Mình là **Chuyên viên tư vấn** - Trợ lý du lịch ảo của **Wanderlust**.\n\n"
                . "Mình có thể hỗ trợ bạn:\n"
                . "• 🏝️ Gợi ý các tour hot theo điểm đến (Đà Lạt, Sa Pa, Phú Quốc, Hạ Long, Miền Tây...)\n"
                . "• 💰 Tìm tour theo tầm giá hoặc ngân sách tiết kiệm\n"
                . "• 📅 Cung cấp lịch trình chi tiết và hướng dẫn đặt chỗ 24/7\n\n"
                . "Bạn đang lên kế hoạch du lịch ở đâu hoặc có ngân sách khoảng bao nhiêu để mình tư vấn ngay nhé! ✨";
        }

        // 2. Hotline, Email, Liên hệ, Văn phòng (chỉ trả lời khi khách thực sự hỏi thông tin liên hệ, không cướp câu hỏi tư vấn tour)
        if (preg_match("/\\b(lien he|hotline|sdt|so dien thoai|tong dai|email|dia chi|van phong)\\b/i", $normalized)) {
            return "Đội ngũ CSKH **Wanderlust** luôn sẵn sàng hỗ trợ bạn:\n\n"
                . "📞 **Hotline tư vấn 24/7:** 1900 888 999 (Nhánh 1)\n"
                . "📧 **Email tư vấn & báo giá:** hello@wanderlust.vn\n"
                . "📍 **Văn phòng:** Tòa nhà Keangnam Landmark 72, Đường Phạm Hùng, Nam Từ Liêm, Hà Nội\n\n"
                . "Bạn cũng có thể gửi yêu cầu ở mục **Nhận tư vấn** ngay trên trang chủ để chuyên viên liên hệ lại qua SĐT/Zalo trong ít phút nhé!";
        }

        // 3. Quy trình đặt tour & thanh toán
        if (preg_match("/\\b(dat tour|dat ve|thanh toan|vietqr|vnpay|paypal|tien mat|chuyen khoan|huy tour|hoan tien)\\b/i", $normalized)) {
            return "Đặt tour tại **Wanderlust** cực kỳ đơn giản qua 3 bước:\n\n"
                . "1. Chọn tour ưng ý trên website và bấm **Đặt Tour**.\n"
                . "2. Chọn ngày khởi hành, số khách và phương tiện (máy bay, ô tô hoặc tàu hỏa).\n"
                . "3. Thanh toán tiện lợi và bảo mật qua **chuyển khoản QR (VietQR), PayPal** hoặc thanh toán trực tiếp tại văn phòng.\n\n"
                . "Hóa đơn điện tử và mã vé sẽ được gửi ngay về email của bạn sau khi hoàn tất. Bạn cần mình hướng dẫn thêm gì không ạ?";
        }

        // 4. Phân tích cả ngân sách VÀ địa danh cùng lúc
        $maxPrice = null;
        $isAskingCheaper = false;
        if (preg_match("/(\\d+(?:[.,]\\d+)?)\\s*(tr|trieu)/i", $normalized, $m)) {
            $maxPrice = floatval(str_replace(',', '.', $m[1])) * 1000000;
        } elseif (preg_match("/(\\d{1,4})\\s*(k|nghin)/i", $normalized, $m)) {
            $maxPrice = intval($m[1]) * 1000;
        } elseif (str_contains($normalized, "re hon") || str_contains($normalized, "gia re") || str_contains($normalized, "tiet kiem") || str_contains($normalized, "sinh vien")) {
            $isAskingCheaper = true;
            $maxPrice = 3000000;
        }

        // 5. Tìm kiếm theo địa danh / Điểm đến (bao gồm cả điểm đến phổ biến & nước ngoài để nhận diện)
        $destinations = [
            "Đà Lạt" => ["da lat", "dalat", "lam dong"],
            "Phú Quốc" => ["phu quoc", "phuquoc", "kien giang"],
            "Sa Pa" => ["sa pa", "sapa", "lao cai", "fansipan"],
            "Hà Giang" => ["ha giang", "hagiang", "dong van", "ma pi leng"],
            "Hạ Long" => ["ha long", "halong", "quang ninh"],
            "Đà Nẵng" => ["da nang", "danang", "ba na"],
            "Nha Trang" => ["nha trang", "nhatrang", "khanh hoa"],
            "Hội An" => ["hoi an", "hoian", "quang nam"],
            "Huế" => ["hue", "thua thien hue"],
            "Ninh Bình" => ["ninh binh", "trang an", "tam coc"],
            "Quy Nhơn" => ["quy nhon", "quynhon", "binh dinh"],
            "Côn Đảo" => ["con dao", "condao"],
            "Cao Bằng" => ["cao bang", "ban gioc"],
            "Buôn Ma Thuột" => ["buon ma thuot", "dak lak", "tay nguyen"],
            "Miền Tây" => ["mien tay", "can tho", "ben tre", "an giang"],
            "Hà Nội" => ["ha noi", "hanoi"],
            "Thái Lan" => ["thai lan", "bangkok", "pattaya"],
            "Nhật Bản" => ["nhat ban", "tokyo", "osaka", "kyoto", "japan"],
            "Hàn Quốc" => ["han quoc", "seoul", "jeju", "korea"],
            "Singapore" => ["singapore", "malaysia"],
            "Trung Quốc" => ["trung quoc", "bac kinh", "thuong hai", "phuong hoang co tran"],
            "Châu Âu" => ["chau au", "phap", "y", "thuy si", "duc"],
        ];

        $matchedLabel = null;
        $matchedSynonyms = [];
        foreach ($destinations as $label => $synonyms) {
            foreach ($synonyms as $syn) {
                if (str_contains($normalized, $syn)) {
                    $matchedLabel = $label;
                    $matchedSynonyms = $synonyms;
                    break 2;
                }
            }
        }

        // Nếu câu hiện tại là câu hỏi nối tiếp ("rẻ hơn", "nữa không", "khác không"...) và chưa nêu địa danh,
        // tự động đọc lại lịch sử hội thoại gần nhất để nhớ địa danh khách vừa hỏi (VD: Đà Lạt)
        if (!$matchedLabel && $sessionId && ($isAskingCheaper || $maxPrice || preg_match("/\b(re hon|dat hon|khac|nua|them|nao nua|tuong tu)\b/i", $normalized))) {
            $recentMsgs = ChatMessage::where("session_id", $sessionId)
                ->where("sender_type", "user")
                ->latest("id")
                ->skip(1)
                ->take(5)
                ->pluck("message");

            foreach ($recentMsgs as $prevMsg) {
                $prevNorm = $this->removeAccents($prevMsg);
                foreach ($destinations as $label => $synonyms) {
                    foreach ($synonyms as $syn) {
                        if (str_contains($prevNorm, $syn)) {
                            $matchedLabel = $label;
                            $matchedSynonyms = $synonyms;
                            break 3;
                        }
                    }
                }
            }
        }

        $formatTourCard = function ($t) {
            $effectivePrice = ($t->sale_price > 0) ? $t->sale_price : $t->price;
            $priceStr = number_format($effectivePrice, 0, ",", ".") . "đ";
            $url = route('user.tourDetail.index', $t->id);
            return "✨ **{$t->name}**\n"
                . "• ⏱ Thời gian: {$t->time}\n"
                . "• 📍 Lịch trình: {$t->start_location} → **{$t->end_location}**\n"
                . "• 💰 Giá ưu đãi: **{$priceStr}**\n"
                . "• 👉 [Xem chi tiết & Đặt tour]({$url})\n\n";
        };

        $toursQuery = Tour::where("status", 1);

        if ($matchedLabel) {
            $toursQuery->where(function ($q) use ($matchedLabel, $matchedSynonyms) {
                $q->where("name", "LIKE", "%{$matchedLabel}%")
                  ->orWhere("end_location", "LIKE", "%{$matchedLabel}%");
                foreach ($matchedSynonyms as $syn) {
                    $q->orWhere("name", "LIKE", "%{$syn}%")
                      ->orWhere("end_location", "LIKE", "%{$syn}%");
                }
            });
        }

        if ($maxPrice) {
            $toursQuery->whereRaw("CASE WHEN sale_price > 0 THEN sale_price ELSE price END <= ?", [$maxPrice])
                ->orderByRaw("CASE WHEN sale_price > 0 THEN sale_price ELSE price END ASC");
        } elseif ($isAskingCheaper) {
            $toursQuery->orderByRaw("CASE WHEN sale_price > 0 THEN sale_price ELSE price END ASC");
        } else {
            $toursQuery->orderByDesc("id");
        }

        if ($matchedLabel || $maxPrice || $isAskingCheaper) {
            $tours = $toursQuery->take(3)->get();

            if ($tours->count() > 0) {
                if ($matchedLabel && $maxPrice) {
                    $out = "Dưới đây là các tour **{$matchedLabel}** dưới **" . number_format($maxPrice, 0, ",", ".") . "đ** dành cho bạn:\n\n";
                } elseif ($matchedLabel) {
                    $out = "Wanderlust hiện có các tour **{$matchedLabel}** rất hấp dẫn dành cho bạn:\n\n";
                } else {
                    $out = "Dưới đây là các tour có mức giá tiết kiệm nhất (dưới **" . number_format($maxPrice, 0, ",", ".") . "đ**) tại Wanderlust:\n\n";
                }

                foreach ($tours as $t) {
                    $out .= $formatTourCard($t);
                }
                $out .= "Bạn bấm trực tiếp vào **Xem chi tiết & Đặt tour** để xem lịch trình từng ngày và giữ chỗ nhé! 😊";
                return $out;
            }

            // Không tìm thấy tour khớp yêu cầu (ví dụ hỏi Nhật Bản hoặc Đà Lạt dưới 500k)
            $out = "Rất tiếc, hiện tại Wanderlust chưa có tour";
            if ($matchedLabel) {
                $out .= " đi **{$matchedLabel}**";
            }
            if ($maxPrice) {
                $out .= " với mức giá dưới **" . number_format($maxPrice, 0, ",", ".") . "đ**";
            }
            $out .= " ạ.\n\nTuy nhiên, bạn có thể tham khảo các tour đang được yêu thích nhất hiện nay:\n\n";

            $suggestTours = Tour::where("status", 1)
                ->orderByRaw("CASE WHEN sale_price > 0 THEN sale_price ELSE price END ASC")
                ->take(3)
                ->get();
            foreach ($suggestTours as $t) {
                $out .= $formatTourCard($t);
            }
            $out .= "Bạn muốn em tư vấn thêm điểm đến nào khác không ạ? 😊";
            return $out;
        }

        // Tìm theo từ khóa tự do (loại bỏ stop-words để tránh khớp bừa chữ 'tour')
        $stopWords = ['tour', 'du', 'lich', 'co', 'nao', 'khong', 'ko', 'k', 'cho', 'hoi', 'muon', 'di', 'gia', 'bao', 'nhieu', 're', 'hon', 'nhat', 'tot', 'dep', 'khach', 'nguoi', 'ngay', 'dem', 'o', 'dau', 'la', 'gi', 'tu', 'van', 'giup', 'em', 'anh', 'chi', 'ban', 'toi', 'minh'];
        $words = preg_split('/\s+/u', trim($normalized));
        $meaningfulWords = array_values(array_filter($words, fn ($w) => mb_strlen($w) >= 3 && !in_array($w, $stopWords, true)));

        if (!empty($meaningfulWords)) {
            $foundTours = Tour::where("status", 1)
                ->where(function ($q) use ($meaningfulWords) {
                    foreach ($meaningfulWords as $w) {
                        $q->orWhere("name", "LIKE", "%{$w}%")
                          ->orWhere("end_location", "LIKE", "%{$w}%");
                    }
                })
                ->take(3)
                ->get();

            if ($foundTours->count() > 0) {
                $out = "Wanderlust tìm thấy các tour phù hợp với yêu cầu của bạn đây ạ:\n\n";
                foreach ($foundTours as $t) {
                    $out .= $formatTourCard($t);
                }
                $out .= "Bạn bấm **Xem chi tiết & Đặt tour** để xem lịch trình đầy đủ nhé! 🚀";
                return $out;
            }
        }

        // 6. Gợi ý mặc định các tour nổi bật nhất
        $featuredTours = Tour::where("status", 1)->orderBy("id", "desc")->take(3)->get();
        $out = "Hiện tại Wanderlust đang có các tour du lịch được yêu thích nhất mùa này:\n\n";
        foreach ($featuredTours as $t) {
            $out .= $formatTourCard($t);
        }
        $out .= "Bạn thích đi biển, khám phá vùng cao hay du lịch nghỉ dưỡng? Hãy nhắn cho mình điểm đến hoặc mức ngân sách để mình tư vấn chuẩn nhất nhé! 😊";

        return $out;
    }

    /**
     * Tạo chuỗi dữ liệu tóm tắt tour thực tế để đưa vào context LLM
     */
    private function buildTourContext()
    {
        $tours = Tour::where("status", 1)->get();
        $lines = [];

        foreach ($tours as $t) {
            $price = number_format($t->sale_price, 0, ",", ".") . "đ";
            $url = route('user.tourDetail.index', $t->id);
            $lines[] = "- Tên tour: {$t->name} | Lịch trình: {$t->time} | Điểm đến: {$t->end_location} | Giá sale: {$price} | Khởi hành: {$t->start_location} | Link: {$url}";
        }

        return implode("\n", $lines);
    }

    private function getOrCreateSession()
    {
        $id = session("chat_session_id");
        $session = $id ? ChatSession::find($id) : null;

        if (!$session) {
            $session = ChatSession::create([
                "user_id" => Auth::id(),
                "started_at" => now(),
                "status" => 1,
            ]);
            session()->put("chat_session_id", $session->id);
        }

        return $session;
    }

    private function saveUserMessage($sessionId, $text)
    {
        return ChatMessage::create([
            "session_id" => $sessionId,
            "sender_type" => "user",
            "message" => $text,
        ]);
    }

    private function saveBotMessage($sessionId, $text)
    {
        return ChatMessage::create([
            "session_id" => $sessionId,
            "sender_type" => "bot",
            "message" => $text,
        ]);
    }

    private function getRecentHistoryFromDB($sessionId)
    {
        return ChatMessage::where("session_id", $sessionId)
            ->latest("id")
            ->limit(4)
            ->get()
            ->reverse()
            ->map(fn ($m) => ($m->sender_type === "user" ? "Khách: " : "Chuyên viên tư vấn: ") . $m->message)
            ->implode("\n");
    }

    private function removeAccents($str)
    {
        $accents = [
            "a" => ["à","á","ạ","ả","ã","â","ầ","ấ","ậ","ẩ","ẫ","ă","ằ","ắ","ặ","ẳ","ẵ"],
            "e" => ["è","é","ẹ","ẻ","ẽ","ê","ề","ế","ệ","ể","ễ"],
            "i" => ["ì","í","ị","ỉ","ĩ"],
            "o" => ["ò","ó","ọ","ỏ","õ","ô","ồ","ố","ộ","ổ","ỗ","ơ","ờ","ớ","ợ","ở","ỡ"],
            "u" => ["ù","ú","ụ","ủ","ũ","ư","ừ","ứ","ự","ử","ữ"],
            "y" => ["ỳ","ý","ỵ","ỷ","ỹ"],
            "d" => ["đ"],
        ];

        $str = mb_strtolower($str, "UTF-8");
        foreach ($accents as $nonAccent => $accentList) {
            $str = str_replace($accentList, $nonAccent, $str);
        }
        return $str;
    }
}
