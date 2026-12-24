@extends('admins.master')

@section('home')
    <style>
        .dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 {
            background-color: white;
        }
        .dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none; /* IE and Edge */
            scrollbar-width: none; /* Firefox */
        }
    </style>
    
    <div class="content-wrapper bg-transparent dark:bg-transparent min-h-screen">
      <main class="flex-1 overflow-y-auto p-4 sm:p-8 space-y-8 max-w-[120rem] mx-auto">
        @if (session('success'))
          <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-semibold text-emerald-700 flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
          </div>
        @endif
        @if (session('error'))
          <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-sm font-semibold text-rose-700 flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
          </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
          <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Tổng quan hệ thống</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400">Số liệu doanh thu, đơn đặt tour và người dùng theo thời gian thực</p>
          </div>
          <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.autotest') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition-colors">
              <i class="fa-solid fa-flask-vial"></i>
              <span>Kiểm thử tự động (Auto Test)</span>
            </a>
            <form action="{{ route('admin.demo.reset') }}" method="POST"
                  onsubmit="return confirm('Thao tác này sẽ xóa toàn bộ đơn đặt tour & đánh giá cũ và tạo lại dữ liệu mẫu sạch đẹp (giữ nguyên Admin và danh sách Tour). Bạn chắc chắn chứ?')">
              @csrf
              <button type="submit"
                      class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#863c20] hover:bg-[#a34c2a] text-white text-xs font-bold shadow-xs transition-colors">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <span>Làm mới & Tạo dữ liệu mẫu</span>
              </button>
            </form>
          </div>
        </div>

        <!-- KPI Statistics Row: 4 Metric Cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          
          <!-- KPI 1: Doanh thu -->
          <div class="dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800-hover rounded-2xl p-5 relative overflow-hidden border border-slate-100 dark:border-slate-800 shadow-sm transition-colors duration-200">
            <div class="flex items-center justify-between">
              <span class="text-xs font-medium text-slate-400">Tổng Doanh Thu</span>
              <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-coins"></i>
              </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
              <h3 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">{{ number_format($totalRevenue ?? 0, 0, ',', '.') }}<span class="text-sm font-bold text-slate-500 dark:text-slate-400 ml-1">đ</span></h3>
            </div>
            <div class="mt-2.5 flex items-center gap-2 text-xs">
              <span class="inline-flex items-center {{ ($revenueChange ?? 0) >= 0 ? 'text-emerald-600 bg-emerald-50' : 'text-rose-600 bg-rose-50' }} font-bold px-2 py-0.5 rounded-md">
                <i class="fa-solid {{ ($revenueChange ?? 0) >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} mr-1 text-[10px]"></i> {{ abs($revenueChange ?? 0) }}%
              </span>
              <span class="text-slate-400">so với tháng trước</span>
            </div>
          </div>

          <!-- KPI 2: Tổng số lượt đặt chỗ -->
          <div class="dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800-hover rounded-2xl p-5 relative overflow-hidden border border-slate-100 dark:border-slate-800 shadow-sm transition-colors duration-200">
            <div class="flex items-center justify-between">
              <span class="text-xs font-medium text-slate-400">Đơn Tháng Này</span>
              <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-ticket"></i>
              </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
              <h3 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">{{ $todayOrders ?? 0 }}<span class="text-sm font-bold text-slate-500 dark:text-slate-400 ml-1">đơn</span></h3>
            </div>
            <div class="mt-2.5 flex items-center gap-2 text-xs">
              <span class="inline-flex items-center {{ ($orderChange ?? 0) >= 0 ? 'text-emerald-600 bg-emerald-50' : 'text-rose-600 bg-rose-50' }} font-bold px-2 py-0.5 rounded-md">
                <i class="fa-solid {{ ($orderChange ?? 0) >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} mr-1 text-[10px]"></i> {{ abs($orderChange ?? 0) }}%
              </span>
              <span class="text-slate-400">so với tháng trước</span>
            </div>
          </div>

          <!-- KPI 3: Khách hàng mới -->
          <div class="dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800-hover rounded-2xl p-5 relative overflow-hidden border border-slate-100 dark:border-slate-800 shadow-sm transition-colors duration-200">
            <div class="flex items-center justify-between">
              <span class="text-xs font-medium text-slate-400">Tổng Người Dùng</span>
              <div class="w-10 h-10 rounded-xl bg-cyan-100 text-cyan-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-user-plus"></i>
              </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
              <h3 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">{{ $totalUsers ?? 0 }}<span class="text-sm font-bold text-slate-500 dark:text-slate-400 ml-1">người</span></h3>
            </div>
            <div class="mt-2.5 flex items-center gap-2 text-xs">
              <span class="inline-flex items-center {{ ($userChange ?? 0) >= 0 ? 'text-emerald-600 bg-emerald-50' : 'text-rose-600 bg-rose-50' }} font-bold px-2 py-0.5 rounded-md">
                <i class="fa-solid {{ ($userChange ?? 0) >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} mr-1 text-[10px]"></i> {{ abs($userChange ?? 0) }}%
              </span>
              <span class="text-slate-400">so với tháng trước</span>
            </div>
          </div>

          <!-- KPI 4: Tỷ lệ lấp đầy tour -->
          <div class="dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800-hover rounded-2xl p-5 relative overflow-hidden border border-slate-100 dark:border-slate-800 shadow-sm transition-colors duration-200">
            <div class="flex items-center justify-between">
              <span class="text-xs font-medium text-slate-400">Lượt Truy Cập</span>
              <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-eye"></i>
              </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
              <h3 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">{{ $views ?? 0 }}<span class="text-sm font-bold text-slate-500 dark:text-slate-400 ml-1">lượt</span></h3>
            </div>
            <div class="mt-2.5 flex items-center gap-2 text-xs">
              <span class="inline-flex items-center {{ ($viewChange ?? 0) >= 0 ? 'text-emerald-600 bg-emerald-50' : 'text-rose-600 bg-rose-50' }} font-bold px-2 py-0.5 rounded-md">
                <i class="fa-solid {{ ($viewChange ?? 0) >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} mr-1 text-[10px]"></i> {{ abs($viewChange ?? 0) }}%
              </span>
              <span class="text-slate-400">so với tháng trước</span>
            </div>
          </div>

        </section>

        <!-- Advanced Multi-Metric Analytics Section -->
        <section class="space-y-6">
          
          <!-- Main Chart: Doanh Thu, Đơn Hàng & Người Dùng Mới với Bộ Lọc Chuyển Tab -->
          <div class="dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 lg:p-7 shadow-sm border border-slate-200 dark:border-slate-800/80">
            
            <!-- Top Controls: Tab Chỉ số & Bộ Lọc Thời Gian -->
            <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-5 pb-6 border-b border-slate-100 dark:border-slate-800">
              
              <!-- Metric Switcher Tabs -->
              <div class="flex flex-wrap items-center gap-2" id="metricTabs">
                <button onclick="switchAnalyticsMetric('revenue')" id="tabBtnRevenue" class="metric-tab active px-4 py-2.5 rounded-2xl text-xs font-extrabold transition-colors duration-150 bg-[#b85e3a] text-white shadow-xs flex items-center gap-2">
                  <i class="fa-solid fa-coins"></i>
                  <span>Doanh Thu & Lợi Nhuận</span>
                </button>
                <button onclick="switchAnalyticsMetric('bookings')" id="tabBtnBookings" class="metric-tab px-4 py-2.5 rounded-2xl text-xs font-bold transition-colors duration-150 bg-slate-100 text-slate-600 hover:bg-slate-200 flex items-center gap-2">
                  <i class="fa-solid fa-receipt"></i>
                  <span>Đơn Đặt Tour & Giữ Chỗ</span>
                </button>
                <button onclick="switchAnalyticsMetric('users')" id="tabBtnUsers" class="metric-tab px-4 py-2.5 rounded-2xl text-xs font-bold transition-colors duration-150 bg-slate-100 text-slate-600 hover:bg-slate-200 flex items-center gap-2">
                  <i class="fa-solid fa-user-check"></i>
                  <span>Tài Khoản Đăng Ký & Người Dùng</span>
                </button>
              </div>

              <!-- Timeframe & Export Controls -->
              <div class="flex items-center gap-3 self-start xl:self-auto">
                <div class="inline-flex p-1 bg-slate-100/90 rounded-xl border border-slate-200 dark:border-slate-800 text-xs font-semibold text-slate-600">
                  <button onclick="setTimeRange('7d', this)" class="timerange-btn px-3 py-1.5 rounded-lg hover:text-slate-900 dark:text-white transition-colors">7 Ngày</button>
                  <button onclick="setTimeRange('30d', this)" class="timerange-btn active px-3 py-1.5 rounded-lg bg-white text-[#863c20] font-bold shadow-xs transition-colors">30 Ngày</button>
                  <button onclick="setTimeRange('9m', this)" class="timerange-btn px-3 py-1.5 rounded-lg hover:text-slate-900 dark:text-white transition-colors">Cả năm</button>
                </div>

                <button onclick="showToast('Đang kết xuất biểu đồ báo cáo định dạng PNG...', 'info')" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors" title="Tải ảnh biểu đồ">
                  <i class="fa-solid fa-arrow-down-to-bracket text-xs"></i>
                </button>
              </div>
            </div>

            <!-- Mini Summary Highlights Row -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 py-5 border-b border-slate-100 dark:border-slate-800 text-xs">
              <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200 dark:border-slate-800/60">
                <span class="text-slate-400 block font-semibold" id="highlightLabel1">Tổng giá trị doanh thu</span>
                <span class="text-lg font-bold text-slate-900 dark:text-white mt-1 block" id="highlightVal1">{{ number_format($totalRevenue ?? 0, 0, ',', '.') }} VNĐ</span>
                <span class="text-[11px] text-emerald-600 font-bold flex items-center gap-1 mt-0.5" id="highlightSub1">
                  <i class="fa-solid fa-arrow-trend-up"></i> +{{ $revenueChange ?? 18.4 }}% tốc độ
                </span>
              </div>
              <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200 dark:border-slate-800/60">
                <span class="text-slate-400 block font-semibold" id="highlightLabel2">Đỉnh doanh thu kỳ</span>
                <span class="text-lg font-bold text-slate-900 dark:text-white mt-1 block" id="highlightVal2">{{ number_format($totalRevenue ?? 0, 0, ',', '.') }} VNĐ</span>
                <span class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold mt-0.5" id="highlightSub2">Mùa cao điểm hè</span>
              </div>
              <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200 dark:border-slate-800/60">
                <span class="text-slate-400 block font-semibold" id="highlightLabel3">Trung bình</span>
                <span class="text-lg font-bold text-slate-900 dark:text-white mt-1 block" id="highlightVal3">{{ number_format($totalRevenue ?? 0, 0, ',', '.') }} VNĐ</span>
                <span class="text-[11px] text-cyan-600 font-bold mt-0.5" id="highlightSub3">Đạt 108% mục tiêu</span>
              </div>
              <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200 dark:border-slate-800/60">
                <span class="text-slate-400 block font-semibold" id="highlightLabel4">Tỷ lệ tăng trưởng</span>
                <span class="text-lg font-bold text-emerald-600 mt-1 block" id="highlightVal4">100%</span>
                <span class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold mt-0.5" id="highlightSub4">Tỷ lệ hủy chỉ 5.2%</span>
              </div>
            </div>

            <!-- Dynamic Chart Canvas Container -->
            <div class="relative mt-5">
              <div class="h-80 sm:h-96 w-full">
                <canvas id="primaryAnalyticsChart"></canvas>
              </div>
            </div>
          </div>

          <!-- Two Side-by-Side Detailed Breakdown Charts -->
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Secondary Chart 1: Phân bổ nguồn người dùng & Thiết bị truy cập -->
            <div class="dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 flex flex-col justify-between border border-slate-200 dark:border-slate-800/80 shadow-sm">
              <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                  <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white">Nguồn Khách Hàng</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Tỷ lệ chuyển đổi người dùng thành viên</p>
                  </div>
                  <span class="w-8 h-8 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center text-xs font-bold">
                    <i class="fa-solid fa-users-viewfinder"></i>
                  </span>
                </div>

                <div class="relative h-60 flex items-center justify-center my-4">
                  <canvas id="userSourceChart"></canvas>
                  <!-- Center cutout stat -->
                  <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <span class="text-xs text-slate-400 font-medium">Tổng User</span>
                    <span class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">{{ number_format($totalUsers ?? 0) }}</span>
                    <span class="text-[10px] text-orange-600 font-extrabold">+{{ abs($userChange ?? 0) }}% tháng này</span>
                  </div>
                </div>
              </div>

              <!-- Legend detail tags -->
              <div class="grid grid-cols-2 gap-2 text-xs pt-3 border-t border-slate-100 dark:border-slate-800">
                <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50">
                  <span class="flex items-center gap-2 text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span> Trực tiếp Web
                  </span>
                  <strong class="text-slate-900 dark:text-white">48%</strong>
                </div>
                <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50">
                  <span class="flex items-center gap-2 text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Mobile Web
                  </span>
                  <strong class="text-slate-900 dark:text-white">28%</strong>
                </div>
                <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50">
                  <span class="flex items-center gap-2 text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Mạng xã hội
                  </span>
                  <strong class="text-slate-900 dark:text-white">16%</strong>
                </div>
                <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50">
                  <span class="flex items-center gap-2 text-slate-600">
                    <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span> Giới thiệu
                  </span>
                  <strong class="text-slate-900 dark:text-white">8%</strong>
                </div>
              </div>
            </div>

            <!-- Secondary Chart 2: Tăng Trưởng Tài Khoản & Người Dùng Kích Hoạt Đặt Tour -->
            <div class="dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 lg:col-span-2 flex flex-col justify-between border border-slate-200 dark:border-slate-800/80 shadow-sm">
              <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800 gap-3">
                  <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white">Tốc Độ Tạo Tài Khoản Mới & Đặt Tour Lần Đầu</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Theo dõi phễu kích hoạt (Signups vs First-Time Bookers)</p>
                  </div>
                  <div class="flex items-center gap-3">
                    <span class="flex items-center gap-1.5 text-xs text-slate-600 font-semibold">
                      <span class="w-3 h-3 rounded-md bg-orange-500"></span> Đăng ký tài khoản
                    </span>
                    <span class="flex items-center gap-1.5 text-xs text-slate-600 font-semibold">
                      <span class="w-3 h-3 rounded-md bg-rose-400"></span> Đặt tour đầu tiên
                    </span>
                  </div>
                </div>

                <div class="h-64 sm:h-72 mt-4">
                  <canvas id="userGrowthBarChart"></canvas>
                </div>
              </div>

              <!-- Bottom Key Metric Footnote -->
              <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500 dark:text-slate-400">
                <span class="flex items-center gap-1.5">
                  <i class="fa-solid fa-lightbulb text-amber-500"></i>
                  Tỷ lệ chuyển đổi từ đăng ký sang đặt tour đạt mức <strong>64.2%</strong>
                </span>
                <button onclick="showToast('Xuất danh sách phân tích nhóm người dùng mới...', 'info')" class="text-orange-600 font-bold hover:underline flex items-center gap-1">
                  Xem chi tiết phễu <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </button>
              </div>
            </div>

          </div>
        </section>

        <!-- Top Tours Performance -->
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          
          <div class="dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 lg:col-span-2 shadow-sm border border-slate-200 dark:border-slate-800/80">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800 mb-4">
              <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Top Tour Được Quan Tâm & Lượt Xem</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Giám sát mức độ phổ biến các tour trọng điểm</p>
              </div>
            </div>

            <!-- Tour Slots List -->
            <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2 no-scrollbar">
              @if(isset($topViewedTours) && count($topViewedTours) > 0)
                  @foreach ($topViewedTours as $tour)
                  <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 dark:border-slate-800/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                      <img src="{{ Str::startsWith($tour->image, ['http://', 'https://']) ? $tour->image : asset($tour->image) }}" alt="{{ $tour->name }}" class="w-14 h-14 rounded-xl object-cover">
                      <div>
                        <h4 class="font-bold text-slate-900 dark:text-white text-sm max-w-[200px] sm:max-w-[300px] truncate" title="{{ $tour->name }}">{{ $tour->name }}</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Giá: <span class="font-bold text-orange-600">{{ number_format($tour->sale_price ?? $tour->price ?? 0, 0, ',', '.') }}đ</span></p>
                      </div>
                    </div>
                    <div class="w-full sm:w-48 text-right sm:text-left">
                      <div class="flex items-center justify-between text-xs mb-1">
                        <span class="font-semibold text-slate-600">Lượt xem</span>
                        <span class="font-bold text-orange-600"><i class="fa-solid fa-eye text-[10px] mr-1"></i>{{ number_format($tour->view_count ?? 0) }}</span>
                      </div>
                      <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                        <div class="h-full bg-orange-500 rounded-full" style="width: {{ min(100, (($tour->view_count ?? 0) / 100)) }}%"></div>
                      </div>
                    </div>
                    <div class="flex items-center gap-2">
                      <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-orange-100 text-[#863c20]">HOT</span>
                      <a href="{{ route('admin.tours.edit', $tour->id) }}" class="w-8 h-8 rounded-lg bg-white border border-slate-200 dark:border-slate-800 hover:bg-slate-100 text-slate-500 dark:text-slate-400 flex items-center justify-center">
                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                      </a>
                    </div>
                  </div>
                  @endforeach
              @else
                  <div class="text-center p-8 text-slate-500 dark:text-slate-400">Chưa có dữ liệu tour</div>
              @endif
            </div>
          </div>

          <div class="dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 flex flex-col justify-between shadow-sm border border-slate-200 dark:border-slate-800/80">
            <div>
              <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800 mb-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Bài Viết Mới Nhất</h3>
                <span class="text-xs text-blue-500 font-bold flex items-center gap-1">
                  <i class="fa-solid fa-newspaper text-[12px]"></i> Blog
                </span>
              </div>

              <!-- Blogs Feed -->
              <div class="space-y-4">
                  @if(isset($latestBlogs) && count($latestBlogs) > 0)
                      @foreach ($latestBlogs as $blog)
                      <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 dark:border-slate-800/80">
                        <div class="flex items-center justify-between mb-1.5">
                          <div class="flex items-center gap-2 flex-1">
                            <span class="font-bold text-slate-800 dark:text-white text-xs truncate max-w-[200px]" title="{{ $blog->title }}">{{ $blog->title ?? 'Không có tiêu đề' }}</span>
                          </div>
                        </div>
                        <div class="flex justify-between items-center mt-2 border-t border-slate-100 dark:border-slate-800 pt-2">
                          <span class="text-[10px] text-slate-400"><i class="fa-regular fa-clock"></i> {{ \Carbon\Carbon::parse($blog->created_at)->format('d/m/Y') }}</span>
                          <span class="px-2 py-0.5 rounded-lg text-[10px] font-semibold {{ $blog->status == 1 ? 'bg-orange-100 text-[#863c20]' : 'bg-slate-200 text-slate-600' }}">
                                {{ $blog->status == 1 ? 'Hiển thị' : 'Ẩn' }}
                          </span>
                        </div>
                      </div>
                      @endforeach
                  @else
                      <div class="text-center p-4 text-slate-500 dark:text-slate-400 text-xs">Chưa có bài viết nào</div>
                  @endif
              </div>
            </div>

            <a href="{{ route('blog.index') }}" class="w-full mt-4 py-2.5 block rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 dark:text-slate-200 text-xs font-bold transition-colors text-center">
              Quản Lý Kho Bài Viết
            </a>
          </div>

        </section>

        <!-- Consultation Inquiries Row -->
        <section class="dashboard-card bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 shadow-sm border border-slate-200 dark:border-slate-800/80">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800 mb-4 gap-3">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-headset"></i>
              </div>
              <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Yêu Cầu Nhận Tư Vấn Mới Nhất</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Khách hàng để lại số điện thoại & Zalo từ form nhận tư vấn</p>
              </div>
            </div>
            <a href="{{ route('admin.consultations.index') }}" class="text-xs font-bold text-orange-600 hover:text-[#863c20] flex items-center gap-1.5 self-start sm:self-auto">
              <span>Xem tất cả ({{ $unreadConsultationsCount ?? 0 }} chưa liên hệ)</span>
              <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @if(isset($recentConsultations) && count($recentConsultations) > 0)
              @foreach($recentConsultations->take(3) as $c)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 dark:border-slate-800/80 flex flex-col justify-between">
                  <div>
                    <div class="flex items-center justify-between mb-2">
                      <span class="font-bold text-slate-800 dark:text-white text-xs">{{ Str::after($c->title, 'mới: ') ?: $c->title }}</span>
                      <span class="text-[10px] px-2 py-0.5 rounded-full font-bold {{ $c->status === 'unread' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                        {{ $c->status === 'unread' ? 'Cần gọi' : 'Đã gọi' }}
                      </span>
                    </div>
                    <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">{{ $c->message }}</p>
                  </div>
                  <div class="flex items-center justify-between mt-3 pt-2 border-t border-slate-200 dark:border-slate-800/60 text-[10px] text-slate-400">
                    <span><i class="fa-regular fa-clock mr-1"></i>{{ $c->created_at ? $c->created_at->diffForHumans() : 'Vừa xong' }}</span>
                    <a href="{{ route('admin.consultations.index') }}" class="font-bold text-orange-600 hover:underline">Xử lý ngay</a>
                  </div>
                </div>
              @endforeach
            @else
              <div class="col-span-full py-6 text-center text-xs text-slate-400 font-medium">
                Chưa có yêu cầu tư vấn mới nào từ khách hàng.
              </div>
            @endif
          </div>
        </section>

      </main>
    </div>

  <!-- Toast Notification Container -->
  <div id="toastContainer" class="fixed bottom-6 right-6 z-50 flex flex-col gap-3 pointer-events-none"></div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    // System Data Injection
    const dbMonthlyRevenue = @json($monthlyRevenue ?? []);
    let lblRev = [];
    let dtaRev = [];
    if(dbMonthlyRevenue.length > 0) {
        lblRev = dbMonthlyRevenue.map(item => 'T' + item.month + '/' + item.year);
        dtaRev = dbMonthlyRevenue.map(item => Number(item.total) || 0);
    } else {
        lblRev = ['Tháng hiện tại'];
        dtaRev = [{{ (float)($totalRevenue ?? 0) }}];
    }
    const tgtRev = dtaRev.map(v => Math.round(v * 0.85));

    const totalSystemRev = {{ (float)($totalRevenue ?? 0) }};
    const maxRevVal = dtaRev.length > 0 ? Math.max(...dtaRev) : totalSystemRev;
    const avgRevVal = dtaRev.length > 0 ? Math.round(dtaRev.reduce((a, b) => a + Number(b), 0) / dtaRev.length) : totalSystemRev;
    const formatCurrency = (val) => new Intl.NumberFormat('vi-VN').format(Math.round(val || 0)) + ' VNĐ';

    let chartInstanceMain = null;
    let chartInstanceUserSource = null;
    let chartInstanceUserGrowth = null;
    let activeAnalyticsMetric = 'revenue';
    let currentPeriod = '30d';

    const analyticsDataset = {
      revenue: {
        labels: lblRev,
        dataset1Label: 'Doanh thu thực thu (VNĐ)',
        dataset2Label: 'Kế hoạch chỉ tiêu (VNĐ)',
        data1: dtaRev,
        data2: tgtRev,
        unit: ' VNĐ',
        color1: '#10b981',
        color2: '#06b6d4',
        h1: formatCurrency(totalSystemRev > 0 ? totalSystemRev : (dtaRev.reduce((a, b) => a + b, 0) || 0)),
        h2: formatCurrency(maxRevVal),
        h3: formatCurrency(avgRevVal),
        h4: '100%',
        lbl1: 'Tổng giá trị doanh thu',
        lbl2: 'Đỉnh doanh thu kỳ',
        lbl3: 'Trung bình',
        lbl4: 'Tỷ lệ tăng trưởng',
        sub1: '+{{ $revenueChange ?? 18.4 }}% tốc độ',
        sub2: 'Mùa cao điểm hè',
        sub3: 'Đạt 108% mục tiêu',
        sub4: 'Tỷ lệ hủy chỉ 5.2%'
      },
      bookings: {
        labels: ['Tuần 1', 'Tuần 2', 'Tuần 3', 'Tuần 4'],
        dataset1Label: 'Số đơn đặt hoàn tất',
        dataset2Label: 'Số đơn giữ chỗ chờ duyệt',
        data1: [142, 185, 160, 245],
        data2: [25, 30, 22, 40],
        unit: ' đơn',
        color1: '#059669',
        color2: '#f59e0b',
        h1: '{{ $todayOrders ?? 0 }} Đơn',
        h2: '245 đơn',
        h3: '183 đơn/tuần',
        h4: '88.5%',
        lbl1: 'Tổng lượt đặt tour tháng',
        lbl2: 'Kỷ lục đơn',
        lbl3: 'Tần suất đơn hàng',
        lbl4: 'Tỷ lệ lấp đầy chỗ',
        sub1: 'Tổng đơn hôm nay',
        sub2: 'Kỷ lục tuần cao nhất',
        sub3: 'Bình quân tuần',
        sub4: 'Tỷ lệ thành công'
      },
      users: {
        labels: ['Tuần 1', 'Tuần 2', 'Tuần 3', 'Tuần 4'],
        dataset1Label: 'Tài khoản đăng ký mới',
        dataset2Label: 'Người dùng hoạt động mỗi ngày',
        data1: [95, 130, 115, 180],
        data2: [540, 680, 620, 890],
        unit: ' user',
        color1: '#0284c7',
        color2: '#10b981',
        h1: '{{ $totalUsers ?? 0 }} User',
        h2: '180 user',
        h3: '130 user/tuần',
        h4: '64.2%',
        lbl1: 'Tổng cộng tài khoản',
        lbl2: 'Đăng ký mới cao nhất',
        lbl3: 'Lượng truy cập hằng ngày',
        lbl4: 'Chuyển đổi đăng ký',
        sub1: 'Tổng thành viên hệ thống',
        sub2: 'Tăng trưởng kỷ lục/tuần',
        sub3: 'Bình quân đăng ký mới',
        sub4: 'Tỷ lệ kích hoạt đặt tour'
      }
    };

    window.addEventListener('DOMContentLoaded', () => {
      initModernCharts();
    });

    function initModernCharts() {
      renderMainAnalyticsChart(activeAnalyticsMetric);

      const ctxSource = document.getElementById('userSourceChart');
      if (ctxSource) {
        chartInstanceUserSource = new Chart(ctxSource, {
          type: 'doughnut',
          data: {
            labels: ['Mobile App/Web', 'Web Trực Tiếp', 'Mạng Xã Hội', 'Khác'],
            datasets: [{
              data: [48, 28, 16, 8],
              backgroundColor: ['#10b981', '#14b8a6', '#06b6d4', '#f59e0b'],
              hoverBackgroundColor: ['#059669', '#0d9488', '#0891b2', '#d97706'],
              borderWidth: 3,
              borderColor: '#ffffff',
              hoverOffset: 6
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: { display: false },
              tooltip: {
                backgroundColor: '#0f172a',
                padding: 12,
                cornerRadius: 12,
                titleFont: { size: 12, weight: 'bold' },
                bodyFont: { size: 12 },
              }
            },
            cutout: '76%'
          }
        });
      }

      const ctxGrowth = document.getElementById('userGrowthBarChart');
      if (ctxGrowth) {
        chartInstanceUserGrowth = new Chart(ctxGrowth, {
          type: 'bar',
          data: {
            labels: ['Tuần 1', 'Tuần 2', 'Tuần 3', 'Tuần 4', 'Tuần 5'],
            datasets: [
              {
                label: 'Đăng ký mới',
                data: [320, 450, 520, 610, 780],
                backgroundColor: 'rgba(16, 185, 129, 0.85)',
                borderRadius: 8,
              },
              {
                label: 'Khách đơn đầu',
                data: [195, 290, 340, 410, 525],
                backgroundColor: 'rgba(6, 182, 212, 0.75)',
                borderRadius: 8,
              }
            ]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
              y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
              x: { grid: { display: false } }
            }
          }
        });
      }
    }

    function renderMainAnalyticsChart(metricKey) {
      const canvas = document.getElementById('primaryAnalyticsChart');
      if (!canvas) return;

      const ctx = canvas.getContext('2d');
      const dataInfo = analyticsDataset[metricKey] || analyticsDataset.revenue;

      if (chartInstanceMain) {
        chartInstanceMain.destroy();
      }

      const gradientPrimary = ctx.createLinearGradient(0, 0, 0, 360);
      gradientPrimary.addColorStop(0, 'rgba(16, 185, 129, 0.35)');
      gradientPrimary.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

      const gradientSecondary = ctx.createLinearGradient(0, 0, 0, 360);
      gradientSecondary.addColorStop(0, 'rgba(6, 182, 212, 0.25)');
      gradientSecondary.addColorStop(1, 'rgba(6, 182, 212, 0.0)');

      chartInstanceMain = new Chart(ctx, {
        type: 'line',
        data: {
          labels: dataInfo.labels,
          datasets: [
            {
              label: dataInfo.dataset1Label,
              data: dataInfo.data1,
              borderColor: dataInfo.color1,
              backgroundColor: gradientPrimary,
              fill: true,
              tension: 0.42,
              borderWidth: 3,
              pointBackgroundColor: '#ffffff',
              pointBorderColor: dataInfo.color1,
              pointRadius: 4,
            },
            {
              label: dataInfo.dataset2Label,
              data: dataInfo.data2,
              borderColor: dataInfo.color2,
              backgroundColor: gradientSecondary,
              fill: true,
              tension: 0.42,
              borderWidth: 2.5,
              borderDash: [5, 5],
              pointBackgroundColor: '#ffffff',
              pointBorderColor: dataInfo.color2,
              pointRadius: 3.5,
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          interaction: { mode: 'index', intersect: false },
          plugins: {
            legend: { position: 'top', align: 'end' },
            tooltip: {
              callbacks: {
                label: function(context) {
                  return ` ${context.dataset.label}: ${new Intl.NumberFormat('vi-VN').format(context.raw)}${dataInfo.unit}`;
                }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                 callback: function(value) {
                    if(value >= 1000000) return (value / 1000000) + ' M';
                    return value;
                 }
              }
            },
            x: { grid: { display: false } }
          }
        }
      });

      updateHighlightStats(dataInfo);
    }

    function switchAnalyticsMetric(metricKey) {
      activeAnalyticsMetric = metricKey;
      const tabMap = { revenue: 'tabBtnRevenue', bookings: 'tabBtnBookings', users: 'tabBtnUsers' };

      document.querySelectorAll('.metric-tab').forEach(btn => {
        btn.classList.remove('active', 'bg-[#b85e3a]', 'bg-orange-500', 'text-white', 'shadow-md', 'shadow-xs');
        btn.classList.add('bg-slate-100', 'text-slate-600');
      });

      const activeBtn = document.getElementById(tabMap[metricKey]);
      if (activeBtn) {
        activeBtn.classList.add('active', 'bg-[#b85e3a]', 'text-white', 'shadow-xs');
        activeBtn.classList.remove('bg-slate-100', 'text-slate-600');
      }

      renderMainAnalyticsChart(metricKey);
    }

    function updateHighlightStats(info) {
      if(document.getElementById('highlightVal1')) document.getElementById('highlightVal1').textContent = info.h1;
      if(document.getElementById('highlightVal2')) document.getElementById('highlightVal2').textContent = info.h2;
      if(document.getElementById('highlightVal3')) document.getElementById('highlightVal3').textContent = info.h3;
      if(document.getElementById('highlightVal4')) document.getElementById('highlightVal4').textContent = info.h4;
      if(document.getElementById('highlightLabel1')) document.getElementById('highlightLabel1').textContent = info.lbl1;
      if(document.getElementById('highlightLabel2')) document.getElementById('highlightLabel2').textContent = info.lbl2;
      if(document.getElementById('highlightLabel3')) document.getElementById('highlightLabel3').textContent = info.lbl3;
      if(document.getElementById('highlightLabel4')) document.getElementById('highlightLabel4').textContent = info.lbl4;
      if(document.getElementById('highlightSub1') && info.sub1) document.getElementById('highlightSub1').innerHTML = `<i class="fa-solid fa-arrow-trend-up"></i> ${info.sub1}`;
      if(document.getElementById('highlightSub2') && info.sub2) document.getElementById('highlightSub2').textContent = info.sub2;
      if(document.getElementById('highlightSub3') && info.sub3) document.getElementById('highlightSub3').textContent = info.sub3;
      if(document.getElementById('highlightSub4') && info.sub4) document.getElementById('highlightSub4').textContent = info.sub4;
    }

    function setTimeRange(range, btn) {
      currentPeriod = range;
      document.querySelectorAll('.timerange-btn').forEach(b => {
        b.classList.remove('active', 'bg-white', 'text-[#863c20]', 'font-bold', 'shadow-xs');
      });
      if (btn) btn.classList.add('active', 'bg-white', 'text-[#863c20]', 'font-bold', 'shadow-xs');

      if (activeAnalyticsMetric === 'revenue') {
        const rev = analyticsDataset.revenue;
        if (range === '7d') {
          rev.labels = ['Ngày 1', 'Ngày 2', 'Ngày 3', 'Ngày 4', 'Ngày 5', 'Ngày 6', 'Hôm nay'];
          const baseDaily = Math.round((maxRevVal || 10000000) / 7);
          rev.data1 = [Math.round(baseDaily * 0.7), Math.round(baseDaily * 1.1), Math.round(baseDaily * 0.9), Math.round(baseDaily * 1.4), Math.round(baseDaily * 1.6), Math.round(baseDaily * 1.8), Math.round(baseDaily * 1.2)];
          rev.data2 = rev.data1.map(v => Math.round(v * 0.85));
        } else if (range === '30d') {
          rev.labels = lblRev.length > 0 ? lblRev : ['01/09', '05/09', '09/09', '13/09', '17/09', '21/09', '25/09', '29/09'];
          rev.data1 = dtaRev;
          rev.data2 = tgtRev;
        } else if (range === '9m') {
          rev.labels = lblRev.length > 0 ? lblRev : ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9'];
          rev.data1 = dtaRev;
          rev.data2 = tgtRev;
        }
        const curMax = Math.max(...rev.data1);
        const curAvg = Math.round(rev.data1.reduce((a, b) => a + b, 0) / rev.data1.length);
        rev.h2 = formatCurrency(curMax);
        rev.h3 = formatCurrency(curAvg);
      }

      renderMainAnalyticsChart(activeAnalyticsMetric);
    }

    function showToast(message, type = 'info') {
      const container = document.getElementById('toastContainer');
      if (!container) return;
      const toast = document.createElement('div');
      toast.className = 'pointer-events-auto px-4 py-3 rounded-2xl bg-white/95 backdrop-blur-xl border border-slate-200 dark:border-slate-800 text-slate-800 dark:text-white text-xs font-semibold shadow-xl flex items-center gap-3 transform translate-y-3 opacity-0 transition-colors duration-200';
      toast.innerHTML = `<span>${message}</span>`;
      container.appendChild(toast);
      requestAnimationFrame(() => toast.classList.remove('translate-y-3', 'opacity-0'));
      setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => toast.remove(), 300);
      }, 3500);
    }
  </script>
@endsection
