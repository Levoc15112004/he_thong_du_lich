<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Order::with(['tour', 'user'])->orderBy('id', 'desc');

        if ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('id', $kw)
                  ->orWhere('name', 'like', "%{$kw}%")
                  ->orWhere('phone', 'like', "%{$kw}%")
                  ->orWhere('email', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', (int) $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();
        $totalCount = Order::count();
        $statusCounts = [
            'pending' => Order::where('status', 0)->count(),
            'deposited' => Order::where('status', 1)->count(),
            'paid' => Order::where('status', 2)->count(),
            'completed' => Order::where('status', 3)->count(),
            'cancelled' => Order::where('status', 4)->count(),
        ];

        return view('admins.Orders.index', compact('orders', 'totalCount', 'statusCounts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
         $order = Order::with([
            'tour',
            'user',
            'payments.transactions'
        ])->findOrFail($id);

        return view('admins.Orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $order = Order::with(['tour', 'user'])->findOrFail($id);

        return view('admins.Orders.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
       $request->validate([
            'status' => 'required|integer|in:0,1,2,3,4,5',
        ]);

        $order = Order::findOrFail($id);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.orders.index', $order->id)
            ->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }

    public function approvePayment(Request $request, $id)
    {
        $order = Order::with(['tour', 'payments'])->findOrFail($id);
        $targetStatus = (int) $request->input('status', 1) === 2 ? 2 : 1;
        $amount = $targetStatus === 2
            ? round($order->total_price, 0)
            : round($order->total_price * 0.3, 0);

        $order->update(['status' => $targetStatus]);

        // Duyệt payment đang chờ hoặc tạo mới nếu chưa có
        $pendingPayment = \App\Models\Payment::where('order_id', $order->id)
            ->where('status', 0)
            ->latest()
            ->first();

        if ($pendingPayment) {
            $pendingPayment->update([
                'status' => 1,
                'amount' => $amount,
                'payment_type' => $targetStatus === 2 ? 'full' : 'deposit',
                'payment_date' => now(),
            ]);
        } else {
            \App\Models\Payment::create([
                'order_id' => $order->id,
                'amount' => $amount,
                'payment_type' => $targetStatus === 2 ? 'full' : 'deposit',
                'payment_method' => 'VietQR',
                'status' => 1,
                'payment_date' => now(),
            ]);
        }

        if ($order->user_id) {
            \App\Models\Notification::create([
                'user_id' => $order->user_id,
                'title' => $targetStatus === 2
                    ? "Admin đã xác nhận thanh toán đủ đơn #{$order->id}"
                    : "Admin đã xác nhận cọc 30% đơn #{$order->id}",
                'message' => $targetStatus === 2
                    ? "Đơn tour #{$order->id} ({$order->tour?->name}) đã được xác nhận thanh toán 100% (" . number_format($amount, 0, ',', '.') . "đ). Bạn đã có thể tải Hóa đơn PDF trong mục Tour của tôi!"
                    : "Đơn tour #{$order->id} ({$order->tour?->name}) đã được xác nhận cọc 30% (" . number_format($amount, 0, ',', '.') . "đ). Vé giữ chỗ đã được kích hoạt!",
                'type' => 'payment',
                'status' => 'unread',
            ]);
        }

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', $targetStatus === 2
                ? 'Đã xác nhận thanh toán đủ 100% cho đơn #' . $order->id . ' và gửi thông báo cho khách hàng!'
                : 'Đã xác nhận cọc 30% cho đơn #' . $order->id . ' và gửi thông báo cho khách hàng!');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Xóa đơn hàng thành công!');
    }
}