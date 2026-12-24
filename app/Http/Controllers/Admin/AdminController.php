<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function home()
    {
        $orders = Order::all();
        $totalRevenue = $orders->sum('total_price');

        $todayOrders = Order::whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->count();

        $yesterdayOrders = Order::whereBetween('created_at', [
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth(),
        ])->count();
        $orderChange = $yesterdayOrders > 0 ? round((($todayOrders - $yesterdayOrders) / $yesterdayOrders) * 100, 1) : 0;

        $totalUsers = DB::table('users')->count();
        $todayUsers = DB::table('users')->whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->count();

        $yesterdayUsers = DB::table('users')->whereBetween('created_at', [
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth(),
        ])->count();
        $userChange = $yesterdayUsers > 0 ? round((($todayUsers - $yesterdayUsers) / $yesterdayUsers) * 100, 1) : 0;

        $totalTours = DB::table('tours')->count();
        $todayTours = DB::table('tours')->whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->count();
        $yesterdayTours = DB::table('tours')->whereBetween('created_at', [
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth(),
        ])->count();
        $tourChange = $yesterdayTours > 0 ? round((($todayTours - $yesterdayTours) / $yesterdayTours) * 100, 1) : 0;

        $views = DB::table('views')->count();
        $todayViews = DB::table('views')->whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->count();

        $yesterdayViews = DB::table('views')->whereBetween('created_at', [
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth(),
        ])->count();
        $viewChange = $yesterdayViews > 0 ? round((($todayViews - $yesterdayViews) / $yesterdayViews) * 100, 1) : 0;

        $todayRevenue = Order::whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->sum('total_price');

        $yesterdayRevenue = Order::whereBetween('created_at', [
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth(),
        ])->sum('total_price');
        $revenueChange = $yesterdayRevenue > 0 ? round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 1) : 0;

        $pendingOrders = Order::where('status', '0')->count();
        $completedOrders = Order::where('status', '1')->count();

        $latestBlogs = DB::table('blogs')->orderBy('created_at', 'desc')->limit(5)->get();

        $topViewedTours = DB::table('views')
            ->join('tours', 'views.tour_id', '=', 'tours.id')
            ->select(
                'tours.id',
                'tours.name',
                'tours.image',
                DB::raw('SUM(views.view) as view_count')
            )
            ->groupBy('tours.id', 'tours.name', 'tours.image')
            ->orderByDesc('view_count')
            ->limit(3)
            ->get();

        $monthlyRevenue = Order::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(total_price) as total')
            ->groupBy('month', 'year')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $unreadConsultationsCount = \App\Models\Notification::where('title', 'like', '%tư vấn%')
            ->where('status', 'unread')
            ->count();

        $recentConsultations = \App\Models\Notification::where('title', 'like', '%tư vấn%')
            ->latest()
            ->limit(5)
            ->get();

        return view('admins.home', compact(
            'orders',
            'views',
            'totalRevenue',
            'totalUsers',
            'totalTours',
            'todayOrders',
            'pendingOrders',
            'completedOrders',
            'latestBlogs',
            'topViewedTours',
            'userChange',
            'tourChange',
            'orderChange',
            'revenueChange',
            'viewChange',
            'monthlyRevenue',
            'unreadConsultationsCount',
            'recentConsultations'
        ));
    }

    public function consultations(Request $request)
    {
        $search = $request->input('search');
        $query = \App\Models\Notification::where('title', 'like', '%tư vấn%');

        if ($search) {
            $query->where('message', 'like', '%' . $search . '%');
        }

        $consultations = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        return view('admins.Consultations.index', compact('consultations', 'search'));
    }

    public function toggleConsultation($id)
    {
        $item = \App\Models\Notification::findOrFail($id);
        $item->status = ($item->status === 'read') ? 'unread' : 'read';
        $item->save();

        return back()->with('success', 'Đã cập nhật trạng thái xử lý yêu cầu tư vấn.');
    }

    public function destroyConsultation($id)
    {
        \App\Models\Notification::where('id', $id)->delete();

        return back()->with('success', 'Đã xóa yêu cầu tư vấn.');
    }

    public function login()
    {
        return view('admins.login');
    }

    public function postLogin(Request $request)
    {
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
        ])) {
            return redirect()->route('admin.home');
        } else {
            return redirect()->back()->with('error', 'Tài khoản hoặc mật khẩu không chính xác. Vui lòng thử lại')->withInput();
        }
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('admin.home');
    }

    public function resetDemoData()
    {
        try {
            \Illuminate\Support\Facades\Artisan::call('db:seed', [
                '--class' => 'CleanAndSeedDemoDataSeeder',
                '--force' => true,
            ]);

            return redirect()->route('admin.home')->with('success', 'Đã dọn dẹp dữ liệu rác và tạo 18 đơn đặt tour + 15 đánh giá mẫu thành công!');
        } catch (\Throwable $e) {
            return redirect()->route('admin.home')->with('error', 'Lỗi khi làm mới dữ liệu: ' . $e->getMessage());
        }
    }

    public function autoTest()
    {
        $sampleTour = \App\Models\Tour::where('status', 1)->orderByDesc('id')->first();
        $sampleTourId = $sampleTour ? $sampleTour->id : 1;

        return view('admins.auto_test', compact('sampleTourId'));
    }
}
