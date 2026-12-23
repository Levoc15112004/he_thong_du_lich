<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Review;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Hiển thị form đánh giá dựa trên order
    public function create($orderId)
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
        $userId = auth()->id();

        // Lấy order và kiểm tra quyền đánh giá
        $order = Order::with('tour')
            ->where('id', $orderId)
            ->where('user_id', $userId)
            ->where('status', 2)
            ->first();

        if (! $order) {
            return back()->with('error', 'Bạn phải thanh toán đơn hàng để đánh giá');
        }

        // Kiểm tra xem order này đã được đánh giá chưa
        $reviewed = Review::where('user_id', $userId)
            ->where('order_id', $order->id)
            ->exists();

        if ($reviewed) {
            return back()->with('error', 'Bạn đã đánh giá đơn hàng này rồi');
        }

        // Lấy tour từ order để hiển thị thông tin
        $tour = $order->tour;

        return view('users.review.create', compact('tour', 'categories', 'order', 'notifications', 'unreadCount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10',
        ]);

        $userId = auth()->id();

        $order = Order::where('id', $request->order_id)
            ->where('user_id', $userId)
            ->where('status', 2)
            ->first();

        if (! $order) {
            return back()->with('error', 'Đơn hàng không hợp lệ hoặc chưa thanh toán');
        }

        // Kiểm tra đã đánh giá chưa
        $reviewed = Review::where('user_id', $userId)
            ->where('order_id', $order->id)
            ->exists();

        if ($reviewed) {
            return back()->with('error', 'Bạn đã đánh giá đơn hàng này rồi');
        }

        // Lưu review
        Review::create([
            'user_id' => $userId,
            'order_id' => $order->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()
            ->route('user.tourDetail.index', $order->tour_id)
            ->with('success', 'Cảm ơn bạn đã đánh giá tour!');
    }

    /**
     * Đánh giá trực tiếp ngay trên trang chi tiết tour
     */
    public function storeDirect(Request $request, $tourId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:1000',
        ], [
            'rating.required' => 'Vui lòng chọn số sao đánh giá.',
            'comment.required' => 'Vui lòng nhập nội dung nhận xét.',
            'comment.min' => 'Nhận xét cần tối thiểu 5 ký tự.',
        ]);

        $tour = Tour::findOrFail($tourId);
        $user = Auth::user();

        $order = Order::where('user_id', $user->id)
            ->where('tour_id', $tour->id)
            ->latest('id')
            ->first();

        if (! $order) {
            $unitPrice = ($tour->sale_price && $tour->sale_price > 0) ? $tour->sale_price : ($tour->price ?: 0);
            $order = Order::create([
                'user_id' => $user->id,
                'tour_id' => $tour->id,
                'name' => $user->name ?? 'Khách hàng',
                'email' => $user->email ?? '',
                'phone' => $user->phone ?: '0900000000',
                'address' => $user->address ?: 'Việt Nam',
                'quantity' => 1,
                'total_price' => $unitPrice,
                'status' => 3,
                'time' => $tour->start_date ?: now()->toDateString(),
            ]);
        }

        Review::create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'rating' => (int) $request->rating,
            'comment' => trim($request->comment),
        ]);

        return redirect()
            ->route('user.tourDetail.index', $tour->id)
            ->with('success', 'Cảm ơn bạn đã gửi đánh giá cho tour!');
    }
}
