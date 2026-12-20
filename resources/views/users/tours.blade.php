@extends('users.master')

@section('meta_title', 'Tất Cả 200+ Tour Du Lịch Việt Nam Uy Tín & Giá Tốt 2026 | Wanderlust')
@section('meta_description', 'Khám phá hơn 200+ tour du lịch trọn gói cao cấp và tiết kiệm khắp Việt Nam: Hạ Long, Sapa, Đà Nẵng, Hội An, Phú Quốc, Đà Lạt. Đặt ngay nhận ưu đãi đến 20%.')
@section('canonical', route('user.tours'))

@section('home')


<div class="search-container min-h-screen bg-slate-50 dark:bg-[#0b1120] text-slate-800 dark:text-slate-100 transition-colors duration-300">
    {{-- HERO HEADER --}}
    <section class="relative pt-28 sm:pt-32 pb-12 border-b border-[#e8e3d8] dark:border-[#2b3239] bg-[#faf8f5] dark:bg-[#151719]">
        <div class="max-w-7xl mx-auto px-6 relative z-10 text-center">
            <div class="stamp-badge mb-4">
                <i class="fa-solid fa-compass text-orange-500"></i>
                Bộ Sưu Tập Tour Toàn Quốc
            </div>
            <h1 class="font-serif mb-3">
                Tất Cả Hành Trình Du Lịch
            </h1>
            <p class="text-slate-600 dark:text-slate-300 font-normal text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Hơn {{ $tours->total() }} điểm đến hấp dẫn khắp 3 miền Việt Nam với lịch trình tối ưu và giá tốt nhất.
            </p>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-6 pb-24">
        {{-- DANH SÁCH CATEGORY TABS (Tất cả hành trình, Biển đảo, Vùng núi, Văn hoá, Sinh thái...) --}}
        <div class="mt-8 mb-6 flex justify-center">
            <div class="bg-white/80 dark:bg-slate-800/80 backdrop-blur-md p-1.5 rounded-full border border-slate-200/80 dark:border-slate-700 shadow-sm inline-flex flex-wrap justify-center gap-2">
                <a href="{{ route('user.tours') }}"
                   class="cate-pill px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-colors bg-[#b85e3a] text-white shadow-xs">
                   Tất cả hành trình
                </a>
                @if(isset($categories))
                    @foreach ($categories as $cate)
                        <a href="{{ route('user.category', $cate->id) }}"
                           class="cate-pill px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-colors text-slate-600 dark:text-slate-300 hover:text-orange-600 dark:hover:text-orange-400 hover:bg-orange-50 dark:hover:bg-slate-700">
                            {{ $cate->name }}
                        </a>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- THANH TÌM KIẾM & BỘ LỌC --}}
        <div class="mt-8 mb-10 bg-white dark:bg-[#1a1e22] rounded-2xl border border-[#e8e3d8] dark:border-[#2b3239] p-4 sm:p-6 shadow-sm">
            <form action="{{ route('user.tours') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-3">
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1.5">Từ khóa tìm kiếm</label>
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" name="keyword" value="{{ request('keyword') }}"
                            placeholder="Tên tour, điểm đến..."
                            class="w-full pl-9 pr-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-sm text-slate-800 dark:text-white focus:outline-none focus:border-[#b85e3a]">
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1.5">Ngày khởi hành</label>
                    <input type="date" name="start_date" min="{{ now()->format('Y-m-d') }}" value="{{ request('start_date') }}"
                        class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-sm text-slate-800 dark:text-white focus:outline-none focus:border-[#b85e3a]">
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1.5">Danh mục</label>
                    <select name="category_id" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-sm text-slate-800 dark:text-white focus:outline-none focus:border-[#b85e3a]">
                        <option value="">Tất cả danh mục</option>
                        @foreach(($allCategories ?? $categories) as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1.5">Điểm đến</label>
                    <select name="destination" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-sm text-slate-800 dark:text-white focus:outline-none focus:border-[#b85e3a]">
                        <option value="">Tất cả điểm đến</option>
                        @if(isset($destinationsList))
                            @foreach($destinationsList as $destName)
                                <option value="{{ $destName }}" {{ request('destination') == $destName ? 'selected' : '' }}>{{ $destName }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1.5">Mức giá</label>
                    <select name="price_range" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-sm text-slate-800 dark:text-white focus:outline-none focus:border-[#b85e3a]">
                        <option value="">Mọi mức giá</option>
                        <option value="under_3m" {{ request('price_range') === 'under_3m' ? 'selected' : '' }}>Dưới 3 triệu</option>
                        <option value="3m_5m" {{ request('price_range') === '3m_5m' ? 'selected' : '' }}>3 - 5 triệu</option>
                        <option value="5m_8m" {{ request('price_range') === '5m_8m' ? 'selected' : '' }}>5 - 8 triệu</option>
                        <option value="over_8m" {{ request('price_range') === 'over_8m' ? 'selected' : '' }}>Trên 8 triệu</option>
                    </select>
                </div>

                <div class="lg:col-span-1 flex items-center gap-1.5">
                    <button type="submit" class="flex-1 py-2.5 px-3 rounded-xl bg-[#b85e3a] hover:bg-[#a34c2a] text-white font-bold text-sm transition-colors flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-filter text-xs"></i> Lọc
                    </button>
                    @if(request()->anyFilled(['keyword', 'start_date', 'category_id', 'destination', 'price_range', 'sort']))
                        <a href="{{ route('user.tours') }}" class="py-2.5 px-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-semibold text-xs transition-colors" title="Đặt lại bộ lọc">
                            Xóa
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Lưới hiển thị tour --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse ($tours as $tour)
                <div class="travel-card group flex flex-col h-full overflow-hidden bg-white travel-card rounded-2xl transition-colors duration-200 cursor-pointer"
                     onclick="window.location.href='{{ route('user.tourDetail.index', $tour->id) }}'">
                    {{-- Tour Image Area --}}
                    <a href="{{ route('user.tourDetail.index', $tour->id) }}" class="relative h-52 overflow-hidden block">
                        <img src="{{ Str::startsWith($tour->image, ['http://', 'https://']) ? $tour->image : asset($tour->image) }}" alt="{{ $tour->name }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            <span class="glass-badge px-3 py-1.5 rounded-full text-[10px] font-bold text-orange-700 bg-white/90 backdrop-blur-md border border-white/40 shadow-sm">
                                <i class="far fa-clock mr-1 text-orange-600"></i> {{ $tour->time }}
                            </span>
                            @if(!empty($tour->start_date))
                                <span class="glass-badge px-3 py-1 rounded-full text-[10px] font-bold text-emerald-700 bg-white/90 backdrop-blur-md border border-white/40 shadow-sm">
                                    <i class="fa-regular fa-calendar mr-1 text-emerald-600"></i> KH: {{ \Carbon\Carbon::parse($tour->start_date)->format('d/m/Y') }}
                                </span>
                            @endif
                        </div>

                        <div class="absolute bottom-4 left-4 right-4">
                             <div class="bg-slate-900/60 backdrop-blur-md px-3.5 py-1.5 rounded-xl border border-white/20 inline-flex items-center gap-1.5 text-xs text-white">
                                <i class="fas fa-map-marker-alt text-amber-400 text-xs"></i>
                                <span class="font-medium truncate">
                                    {{ $tour->start_location ?? 'Hà Nội' }} <i class="fas fa-arrow-right mx-1 opacity-70 text-[10px]"></i> {{ $tour->end_location }}
                                </span>
                             </div>
                        </div>
                    </a>

                    {{-- Tour Content Area --}}
                    <div class="p-5 flex flex-col flex-grow">
                        <div class="mb-3">
                             <a href="{{ route('user.tourDetail.index', $tour->id) }}" class="block">
                                 <h2 class="font-serif text-base font-bold text-slate-900 dark:text-white group-hover:text-[#b85e3a] transition-colors line-clamp-2 leading-snug">
                                     {{ $tour->name }}
                                 </h2>
                             </a>
                        </div>

                        <div class="mt-auto pt-3 border-t border-slate-100">
                            <div class="flex items-baseline justify-between mb-3">
                                <div>
                                    <p class="text-[11px] font-semibold text-slate-400 font-medium">Giá hành trình</p>
                                    <p class="text-xl font-extrabold text-[#b85e3a] font-serif">
                                        {{ number_format($tour->sale_price ?? $tour->price) }}<span class="text-sm font-semibold ml-0.5">đ</span>
                                    </p>
<span class="text-[10px] text-slate-400 block -mt-0.5">Giá từ • Gói xe du lịch</span>
                                </div>
                                @if($tour->price > $tour->sale_price)
                                    <p class="text-xs text-slate-400 line-through">
                                        {{ number_format($tour->price) }}đ
                                    </p>
                                @endif
                            </div>

                            <a href="{{ route('user.tourDetail.index', $tour->id) }}"
                               class="w-full block text-center py-2.5 rounded-xl bg-[#b85e3a] hover:bg-[#a34c2a] text-white font-bold text-xs font-medium shadow-xs transition-colors"
                               onclick="event.stopPropagation()">
                                Xem Chi Tiết & Đặt Tour
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-32 text-center bg-white rounded-[3rem] border border-dashed border-slate-200">
                    <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-slate-200 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">Không tìm thấy tour nào</h3>
                    <p class="text-slate-400 font-medium mb-8">Rất tiếc, chúng tôi không tìm thấy hành trình nào phù hợp với tìm kiếm của bạn.</p>
                    <a href="{{ route('user.home') }}" class="text-blue-600 font-bold text-sm border-b-2 border-blue-600 pb-1">Trở về trang chủ</a>
                </div>
            @endforelse
        </div>

        {{-- Phân trang --}}
        <div class="mt-20 flex justify-center">
            @if($tours instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="bg-white dark:bg-slate-800 p-2 sm:p-3 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700">
                    {{ $tours->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
    </main>
</div>
@endsection
