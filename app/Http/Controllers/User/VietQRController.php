<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class VietQRController extends Controller
{
    /**
     * Webhook nhận Callback Biến động số dư từ VietQR (Transaction Sync)
     */
    public function handleTransactionSync(Request $request)
    {
        Log::info('VietQR Webhook:', [
            'headers' => $request->headers->all(),
            'body' => $request->all()
        ]);

        // Xác thực bảo mật Webhook từ VietQR
        if (!$this->verifyAuth($request)) {
            Log::warning('VietQR Webhook Unauthorized');
            return response()->json([
                'error' => true,
                'toastMessage' => 'Xác thực tài khoản VietQR thất bại'
            ], 401);
        }

        try {
            $data = $request->all();

            // Chuẩn hóa dữ liệu nếu VietQR bọc trong mảng 'data'
            if (isset($data['data'])) {
                $item = is_array($data['data']) && isset($data['data'][0]) ? $data['data'][0] : $data['data'];
            } else {
                $item = $data;
            }

            // Hỗ trợ cả định dạng VietQR và SePay Webhook
            $amount = (float)($item['transferAmount'] ?? $item['amount'] ?? 0);
            $content = $item['content'] ?? ($item['description'] ?? '');
            $orderId = $item['orderId'] ?? null;
            $transactionId = (string)($item['referenceCode'] ?? $item['transactionid'] ?? $item['id'] ?? ('TX' . time()));
            $rawType = strtolower((string)($item['transferType'] ?? $item['transType'] ?? ($item['type'] ?? 'C')));
            $isCredit = in_array($rawType, ['c', 'in', 'credit'], true);

            if (!$orderId && preg_match('/(?:WANDERLUST\s*)?DH\s*(\d+)/i', $content, $matches)) {
                $orderId = $matches[1];
            }

            if (!$orderId) {
                return response()->json([
                    'error' => true,
                    'errorReason' => 'ORDER_NOT_FOUND',
                    'toastMessage' => 'Không tìm thấy mã đơn hàng',
                    'object' => null
                ], 400);
            }

            $order = Order::find($orderId);
            if (!$order) {
                return response()->json([
                    'error' => true,
                    'errorReason' => 'ORDER_NOT_FOUND',
                    'toastMessage' => "Không tìm thấy đơn hàng #{$orderId}",
                    'object' => null
                ], 404);
            }

            if ($isCredit && $amount > 0) {
                $previousPaid = $order->payments()->where('status', 1)->sum('amount');
                $isFullPayment = ($previousPaid + $amount) >= ($order->total_price - 1000);
                $newStatus = $isFullPayment ? 2 : 1;
                $order->update(['status' => $newStatus]);

                $paymentType = 'deposit';
                if ($isFullPayment) {
                    $paymentType = ($previousPaid > 0) ? 'final' : 'full';
                }

                $payment = Payment::create([
                    'order_id' => $order->id,
                    'amount' => $amount,
                    'payment_type' => $paymentType,
                    'payment_method' => 'VietQR',
                    'status' => 1,
                    'payment_date' => now(),
                ]);

                Transaction::create([
                    'payment_id' => $payment->id,
                    'transaction_type' => 'credit',
                    'amount' => $amount,
                    'transaction_code' => $transactionId,
                    'response_data' => json_encode($data),
                    'status' => 'success',
                ]);

                if ($order->user_id) {
                    Notification::create([
                        'user_id' => $order->user_id,
                        'title' => $isFullPayment ? 'Thanh toán 100% VietQR thành công' : 'Thanh toán cọc 30% VietQR thành công',
                        'message' => $isFullPayment
                            ? "Đơn tour #{$order->id} ({$order->tour->name}) đã hoàn tất thanh toán 100% (" . number_format($amount, 0, ',', '.') . "đ) qua VietQR. Vé điện tử đã sẵn sàng!"
                            : "Đơn tour #{$order->id} ({$order->tour->name}) đã nhận được khoản thanh toán cọc " . number_format($amount, 0, ',', '.') . "đ qua VietQR. Vé giữ chỗ đã được kích hoạt!",
                        'type' => 'payment',
                        'status' => 'unread',
                    ]);
                }

                $admins = User::where('role', 'admin')->get();
                foreach ($admins as $admin) {
                    Notification::create([
                        'user_id' => $admin->id,
                        'title' => "Biến động số dư VietQR: Đơn #{$order->id}",
                        'message' => "Khách hàng {$order->name} đã chuyển khoản " . number_format($amount, 0, ',', '.') . "đ (" . ($isFullPayment ? '100%' : 'cọc 30%') . ") cho tour #{$order->id} qua VietQR.",
                        'type' => 'payment',
                        'status' => 'unread',
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'error' => false,
                    'errorReason' => null,
                    'toastMessage' => 'Transaction processed successfully',
                    'object' => ['reftransactionid' => $transactionId]
                ], 200);
            }

            return response()->json(['error' => false, 'toastMessage' => 'Bỏ qua giao dịch không phải ghi có', 'object' => null], 200);
        } catch (\Throwable $e) {
            Log::error('VietQR Webhook Error: ' . $e->getMessage());
            return response()->json(['error' => true, 'toastMessage' => $e->getMessage(), 'object' => null], 500);
        }
    }

    /**
     * API kiểm tra trạng thái đơn hàng thời gian thực cho Client Polling
     */
    public function checkOrderStatus($order_id)
    {
        $order = Order::with('payments')->find($order_id);
        if (!$order) {
            return response()->json([
                'paid' => false,
                'expired' => true,
                'status' => -1,
                'message' => 'Đơn hàng đã hết hạn thanh toán (15 phút) và đã được tự động xóa.',
                'redirect_url' => route('user.tours'),
            ], 200);
        }

        $hasSuccess = $order->payments->where('status', 1)->count() > 0;
        $isPaid = ($order->status == 1 || $order->status == 2 || $hasSuccess);

        return response()->json([
            'order_id' => $order->id,
            'status' => $order->status,
            'paid' => $isPaid,
            'expired' => false,
            'redirect_url' => $order->status == 2
                ? route('tour.thankyou.final', $order->id)
                : route('tour.thankyou', $order->id) . '?method=bank',
        ]);
    }

    /**
     * Khách hàng bấm xác nhận đã chuyển khoản thủ công (khi chưa tích hợp Webhook ngân hàng tự động)
     */
    public function confirmManualTransfer(Request $request, $order_id)
    {
        $order = Order::with('tour')->findOrFail($order_id);
        if ((int) $order->user_id !== (int) Auth::id() && Auth::user()?->role !== 'admin') {
            abort(403, 'Bạn không có quyền thao tác trên đơn hàng này.');
        }

        $rate = (int) $request->input('rate', 30) === 100 ? 100 : 30;
        $amount = $rate === 100 ? round($order->total_price, 0) : round($order->total_price * 0.3, 0);

        // Tạo bản ghi thanh toán chờ duyệt nếu chưa có
        $existingPending = Payment::where('order_id', $order->id)
            ->where('payment_method', 'VietQR')
            ->where('status', 0)
            ->first();

        if (!$existingPending) {
            Payment::create([
                'order_id' => $order->id,
                'amount' => $amount,
                'payment_type' => $rate === 100 ? 'full' : 'deposit',
                'payment_method' => 'VietQR',
                'status' => 0, // Chờ admin xác nhận
                'payment_date' => now(),
            ]);
        }

        // Gửi thông báo cho Admin
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => "Khách báo đã chuyển khoản đơn #{$order->id}",
                'message' => "Khách hàng {$order->name} vừa xác nhận đã chuyển khoản " . number_format($amount, 0, ',', '.') . "đ ({$rate}%) cho đơn #{$order->id} ({$order->tour?->name}). Vui lòng kiểm tra sao kê và duyệt đơn!",
                'type' => 'payment',
                'status' => 'unread',
            ]);
        }

        // Gửi thông báo cho User
        Notification::create([
            'user_id' => $order->user_id,
            'title' => "Đã gửi xác nhận chuyển khoản đơn #{$order->id}",
            'message' => "Hệ thống đã tiếp nhận thông báo chuyển khoản " . number_format($amount, 0, ',', '.') . "đ cho đơn #{$order->id}. Quản trị viên sẽ kiểm tra và xác nhận trong ít phút.",
            'type' => 'payment',
            'status' => 'unread',
        ]);

        return redirect()->route('user.tours.booked')->with('success', 'Đã gửi xác nhận chuyển khoản cho đơn #' . $order->id . '! Admin sẽ kiểm tra và kích hoạt vé của bạn sớm nhất.');
    }

    /**
     * Giả lập thanh toán thành công (Phục vụ Demo / Test nhanh - chỉ bật khi không phải production và cấu hình cho phép)
     */
    public function simulateSuccessPayment(Request $request, $order_id)
    {
        if (app()->environment('production') || !config('services.vietqr.allow_test_pay', false)) {
            abort(404);
        }

        $order = Order::findOrFail($order_id);
        if ((int) $order->user_id !== (int) Auth::id() && Auth::user()?->role !== 'admin') {
            abort(403, 'Bạn không có quyền thao tác trên đơn hàng này.');
        }

        $rate = (int) $request->query('rate', 30) === 100 ? 100 : 30;
        $payAmount = $rate === 100 ? round($order->total_price, 0) : round($order->total_price * 0.3, 0);
        $expectedPass = config('services.vietqr.password') ?: env('VIETQR_PASSWORD');

        $dummyRequest = new Request([
            'bankaccount' => config('services.vietqr.account_no') ?: env('VIETQR_ACCOUNT_NO'),
            'amount' => $payAmount,
            'transType' => 'C',
            'content' => "WANDERLUST DH{$order->id}",
            'transactionid' => 'VQR_TEST_' . time(),
            'transactiontime' => now()->timestamp * 1000,
            'orderId' => (string)$order->id,
            'password' => $expectedPass,
        ]);
        if ($expectedPass) {
            $dummyRequest->headers->set('Authorization', 'Basic ' . $expectedPass);
        }

        $this->handleTransactionSync($dummyRequest);

        if ($rate === 100) {
            return redirect()->route('tour.thankyou.final', $order->id)->with('success', 'Thanh toán 100% VietQR thành công! Vé điện tử đã được kích hoạt.');
        }

        return redirect()->route('tour.thankyou', $order->id)->with('success', 'Thanh toán cọc 30% VietQR thành công! Tiền đã vào tài khoản và tour đã được kích hoạt.');
    }

    /**
     * Xác thực thông tin tài khoản hệ thống từ VietQR
     */
    private function verifyAuth(Request $request): bool
    {
        // Nếu là webhook từ SePay (có transferAmount / transferType)
        if ($request->has('transferAmount') || $request->has('transferType')) {
            $sepayKey = env('SEPAY_API_KEY');
            if (!$sepayKey) {
                return true;
            }
            $authHeader = $request->header('Authorization', '');
            return str_contains($authHeader, (string)$sepayKey);
        }

        $expectedUser = config('services.vietqr.username') ?: env('VIETQR_USERNAME');
        $expectedPass = config('services.vietqr.password') ?: env('VIETQR_PASSWORD');

        // Chưa cấu hình xác thực thì bỏ qua
        if (!$expectedUser && !$expectedPass) {
            return true;
        }

        // 1. Chuẩn HTTP Basic Auth
        if ($request->getUser() === $expectedUser && $request->getPassword() === $expectedPass) {
            return true;
        }

        // 2. Kiểm tra Authorization header (Basic / Bearer)
        $authHeader = $request->header('Authorization', '');
        if ($authHeader) {
            $expectedBasic1 = 'Basic ' . base64_encode("{$expectedUser}:{$expectedPass}");
            $expectedBasic2 = 'Basic ' . $expectedPass;
            if (hash_equals($expectedBasic1, $authHeader) || hash_equals($expectedBasic2, $authHeader)) {
                return true;
            }
            if (str_contains($authHeader, (string)$expectedPass) || str_contains($authHeader, (string)$expectedUser)) {
                return true;
            }
        }

        // 3. Header X-API-KEY / api-key
        $apiKey = $request->header('X-API-KEY') ?: $request->header('api-key');
        if ($apiKey && ($apiKey === $expectedPass || $apiKey === $expectedUser)) {
            return true;
        }

        // 4. Kiểm tra trong params / body (nếu truyền qua form data)
        $inputPass = $request->input('password') ?: $request->input('token');
        $inputUser = $request->input('username');
        if (($inputUser === $expectedUser && $inputPass === $expectedPass) || $inputPass === $expectedPass) {
            return true;
        }

        return false;
    }
}
