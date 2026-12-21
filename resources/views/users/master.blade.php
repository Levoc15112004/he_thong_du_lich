<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- ================= SEO META TAGS ================= --}}
    <title>@yield('meta_title', 'Wanderlust - Tour Du Lịch Việt Nam Uy Tín & Giá Tốt Nhất 2026')</title>
    <meta name="description" content="@yield('meta_description', 'Khám phá hơn 200+ tour du lịch trọn gói cao cấp khắp Việt Nam: Hạ Long, Sapa, Đà Nẵng, Hội An, Phú Quốc, Đà Lạt cùng Wanderlust. Giữ chỗ tức thì, bảo hiểm 100tr, cam kết giá tốt.')">
    <meta name="keywords" content="@yield('meta_keywords', 'tour du lich, du lich viet nam, tour ha long, tour sapa, tour da nang, tour phu quoc, tour da lat, dat tour gia re, tour cao cap, wanderlust')">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="Wanderlust Travel Vietnam">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="alternate" hreflang="vi-VN" href="@yield('canonical', url()->current())">

    {{-- ================= GEO META TAGS (VIETNAM) ================= --}}
    <meta name="geo.region" content="VN">
    <meta name="geo.placename" content="Vietnam">
    <meta name="geo.position" content="16.0544;107.5459">
    <meta name="ICBM" content="16.0544, 107.5459">

    {{-- ================= OPEN GRAPH / SOCIAL ================= --}}
    <meta property="og:locale" content="vi_VN">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Wanderlust">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:title" content="@yield('meta_title', 'Wanderlust - Đặt Tour Du Lịch Trọn Gói Uy Tín')">
    <meta property="og:description" content="@yield('meta_description', 'Khám phá 200+ tour du lịch khắp Việt Nam với giá ưu đãi, hành trình hấp dẫn và dịch vụ chuẩn 5 sao.')">
    <meta property="og:image" content="@yield('og_image', asset('assets/img/logo_title.svg'))">

    {{-- ================= TWITTER CARDS ================= --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('meta_title', 'Wanderlust - Tour Du Lịch Việt Nam')">
    <meta name="twitter:description" content="@yield('meta_description', 'Khám phá 200+ tour du lịch khắp Việt Nam với giá ưu đãi cùng Wanderlust.')">
    <meta name="twitter:image" content="@yield('og_image', asset('assets/img/logo_title.svg'))">

    {{-- ================= STRUCTURED DATA SCHEMA (JSON-LD) ================= --}}
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "WebSite",
          "@id": "{{ url('/') }}#website",
          "url": "{{ url('/') }}",
          "name": "Wanderlust",
          "description": "Nền tảng đặt tour du lịch trực tuyến số 1 Việt Nam",
          "potentialAction": {
            "@type": "SearchAction",
            "target": "{{ route('user.search') }}?keyword={search_term_string}",
            "query-input": "required name=search_term_string"
          }
        },
        {
          "@type": "TravelAgency",
          "@id": "{{ url('/') }}#agency",
          "name": "Wanderlust Travel Vietnam",
          "url": "{{ url('/') }}",
          "logo": "{{ asset('assets/img/logo_title.svg') }}",
          "telephone": "+841900888999",
          "email": "hello@wanderlust.vn",
          "priceRange": "1.000.000 - 25.000.000 VND",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Tràng Tiền, Hoàn Kiếm",
            "addressLocality": "Hà Nội",
            "addressRegion": "Hà Nội",
            "addressCountry": "VN"
          }
        }
      ]
    }
    </script>
    @yield('schema')

    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/logo_title.svg') }}">
    <script>
      if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
      } else {
        document.documentElement.classList.remove('dark');
      }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,600;1,700&display=swap&subset=vietnamese" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

     <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: { sans: ['"Be Vietnam Pro"', 'system-ui', 'sans-serif'] },
          colors: {
            brand: {
              50: '#fff7ed',
              100: '#ffedd5',
              200: '#fed7aa',
              300: '#fdba74',
              400: '#fb923c',
              500: '#f97316',
              600: '#ea580c',
              700: '#c2410c',
              800: '#9a3412',
              900: '#7c2d12',
            },
            coral: {
              50: '#fff1f2',
              100: '#ffe4e6',
              200: '#fecdd3',
              500: '#f43f5e',
              600: '#e11d48',
              700: '#be123c',
            },
            amber: {
              50: '#fffbeb',
              100: '#fef3c7',
              500: '#f59e0b',
              600: '#d97706',
              700: '#b45309',
            }
          },
          animation: {
            'pulse-soft': 'pulseSoft 3s ease-in-out infinite',
            'float-slow': 'floatSlow 4s ease-in-out infinite alternate',
            'shimmer': 'shimmer 2.5s linear infinite',
          },
          keyframes: {
            pulseSoft: {
              '0%, 100%': { opacity: 0.85, transform: 'scale(1)' },
              '50%': { opacity: 1, transform: 'scale(1.03)' },
            },
            floatSlow: {
              '0%': { transform: 'translateY(0px)' },
              '100%': { transform: 'translateY(-6px)' },
            },
            shimmer: {
              '0%': { transform: 'translateX(-100%)' },
              '100%': { transform: 'translateX(100%)' }
            }
          }
        }
      }
    }
  </script>

  
  
  <style>
    /* Editorial Paper Canvas */
    body {
      background-color: #fbf9f6;
      color: #1e2226;
      font-family: 'Be Vietnam Pro', system-ui, -apple-system, sans-serif;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    h1, h2, h3, .font-serif, .font-editorial {
      font-family: 'Playfair Display', Georgia, serif;
      letter-spacing: -0.015em;
    }

    /* Refined tactile travel card (solid, crisp border, elegant lift) */
    .travel-card, .premium-card, .glass-card-interactive {
      background: #ffffff;
      border: 1px solid #e8e3d8;
      box-shadow: 0 1px 3px rgba(21, 23, 25, 0.04), 0 6px 20px -4px rgba(21, 23, 25, 0.05);
      transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .travel-card:hover, .premium-card:hover, .glass-card-interactive:hover {
      border-color: #cf8a6e;
      transform: translateY(-4px);
      box-shadow: 0 4px 6px -1px rgba(21, 23, 25, 0.05), 0 16px 32px -8px rgba(184, 94, 58, 0.12);
    }

    .glass-panel-light {
      background: #ffffff;
      border: 1px solid #e8e3d8;
      box-shadow: 0 4px 20px -4px rgba(21, 23, 25, 0.06);
    }

    /* Heritage stamp badge */
    .stamp-badge, .glass-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.375rem;
      padding: 0.25rem 0.75rem;
      font-size: 0.6875rem;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      border-radius: 9999px;
      border: 1px solid #e8dfd1;
      background: #faf6f0;
      color: #863c20;
    }

    /* Cinematic Banner Vignette */
    .hero-cinematic-overlay {
      background: linear-gradient(
        180deg, 
        rgba(18, 22, 26, 0.55) 0%, 
        rgba(18, 22, 26, 0.30) 40%, 
        rgba(18, 22, 26, 0.70) 80%, 
        #fbf9f6 100%
      );
    }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    .nav-link {
      white-space: nowrap !important;
      word-break: keep-all !important;
      flex-shrink: 0 !important;
    }

    /* Dark Theme - Obsidian Slate */
    html.dark {
      color-scheme: dark;
    }
    html.dark body {
      background-color: #121518 !important;
      color: #f1f4f7 !important;
    }
    html.dark .travel-card,
    html.dark .premium-card,
    html.dark .glass-card-interactive,
    html.dark .glass-panel-light,
    html.dark .bg-white {
      background-color: #1a1e22 !important;
      border-color: #2b3239 !important;
      color: #f1f4f7 !important;
    }
    html.dark .travel-card:hover,
    html.dark .premium-card:hover,
    html.dark .glass-card-interactive:hover {
      border-color: #b85e3a !important;
      box-shadow: 0 16px 32px -8px rgba(0, 0, 0, 0.6) !important;
    }
    html.dark .hero-cinematic-overlay {
      background: linear-gradient(
        180deg, 
        rgba(18, 22, 26, 0.65) 0%, 
        rgba(18, 22, 26, 0.40) 40%, 
        rgba(18, 22, 26, 0.80) 80%, 
        #121518 100%
      ) !important;
    }
    html.dark .stamp-badge,
    html.dark .glass-badge {
      background-color: #231b17 !important;
      border-color: #4a2818 !important;
      color: #e0b09c !important;
    }
    html.dark .bg-slate-50, html.dark .bg-gray-50, html.dark .bg-\[\#fafaf9\], html.dark .bg-\[\#f8fafc\] {
      background-color: #121518 !important;
    }
    html.dark .search-container,
    html.dark .category-container,
    html.dark .blog-container,
    html.dark .contact-container {
      background-color: #121518 !important;
      color: #f1f4f7 !important;
    }
    html.dark .text-slate-900, html.dark .text-slate-800, html.dark .text-gray-900, html.dark .text-gray-800, html.dark .text-black {
      color: #f6f8fa !important;
    }
    html.dark .text-slate-700, html.dark .text-gray-700, html.dark .text-slate-600, html.dark .text-gray-600 {
      color: #cbd3dc !important;
    }
    html.dark .text-slate-500, html.dark .text-gray-500, html.dark .text-slate-400, html.dark .text-gray-400 {
      color: #929da9 !important;
    }
    html.dark .border-slate-100, html.dark .border-slate-200, html.dark .border-gray-200, html.dark .border-gray-100 {
      border-color: #2b3239 !important;
    }
    html.dark select option {
      background-color: #1a1e22 !important;
      color: #f6f8fa !important;
    }
    html.dark footer {
      background-color: #101214 !important;
      border-color: #22272c !important;
      color: #929da9 !important;
    }
    html.dark footer .text-slate-900 {
      color: #f8fafc !important;
    }
    html.dark input:not([type="checkbox"]):not([type="radio"]), 
    html.dark select, 
    html.dark textarea {
      background-color: #1a1e22 !important;
      color: #f6f8fa !important;
      border-color: #38424d !important;
    }
  </style>
</head>
<body class="bg-[#fafaf9] text-slate-800 font-sans antialiased overflow-x-hidden relative selection:bg-orange-500 selection:text-white">

  
  <div class="fixed bottom-10 left-1/3 w-[400px] h-[400px] bg-amber-400/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <!-- Header -->
    @php
        $isHomePage = request()->routeIs('user.home');
    @endphp
    <header id="mainHeader" class="fixed top-0 left-0 right-0 z-50 {{ $isHomePage ? 'bg-transparent border-b border-white/10' : 'bg-white shadow-md border-b border-slate-200' }} transition-colors duration-300">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-[84px] flex items-center justify-between gap-4">
            
            <!-- LOGO AREA -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0 group">
                <div class="w-10 h-10 md:w-11 md:h-11 rounded-xl bg-[#863c20] text-white flex items-center justify-center shadow-xs group-hover:bg-[#a34c2a] transition-colors duration-150">
                    <i class="fa-solid fa-compass text-xl md:text-2xl"></i>
                </div>
                <div class="flex flex-col hidden sm:flex">
                    <span id="logoText" class="text-xl md:text-2xl font-serif {{ $isHomePage ? 'text-white' : 'text-slate-900 dark:text-white' }} leading-none transition-colors duration-300">
      Wander<span class="text-[#cf8a6e]">lust</span>
  </span>
  <span id="logoSubtext" class="text-[9px] md:text-[10px] tracking-[0.22em] uppercase {{ $isHomePage ? 'text-slate-200' : 'text-slate-500 dark:text-slate-400' }} font-semibold mt-1 transition-colors duration-300">VIETNAM TRAVEL</span>
                </div>
            </a>

            <!-- NAVIGATION MAIN (More spaced out, no heavy pill background) -->
            <nav id="mainNav" class="hidden xl:flex flex-1 items-center justify-center gap-1 2xl:gap-2 flex-nowrap shrink-0">
                <a href="{{ url('/') }}" class="nav-link whitespace-nowrap px-3 2xl:px-4 py-2 rounded-full text-[14px] 2xl:text-[15px] font-bold {{ $isHomePage ? 'text-white hover:bg-white/15' : 'text-slate-700 hover:text-[#b85e3a] hover:bg-[#faf6f0]' }} transition-colors">Trang chủ</a>
                
                @php
                    $navCategories = \App\Models\Category::where('status', 1)
                        ->whereNull('parent_id')
                        ->with('children')
                        ->take(4)
                        ->get();
                @endphp
                @foreach ($navCategories as $cat)
                    @if($cat->children->count() > 0)
                        <div class="relative group shrink-0">
                            <button class="nav-link whitespace-nowrap px-3 2xl:px-4 py-2 rounded-full text-[14px] 2xl:text-[15px] font-bold {{ $isHomePage ? 'text-slate-200 hover:text-white hover:bg-white/15' : 'text-slate-700 hover:text-[#b85e3a] hover:bg-[#faf6f0]' }} transition-colors flex items-center gap-1.5 focus:outline-none">
                                <span>{{ $cat->name }}</span>
                                <i class="fa-solid fa-angle-down text-[10px] opacity-70 group-hover:-rotate-180 transition-transform duration-300"></i>
                            </button>
                            <!-- Dropdown -->
                            <div class="absolute left-1/2 -translate-x-1/2 top-full pt-3 w-56 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-colors duration-200 z-50">
                                <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-xl border border-slate-100 p-2 transform scale-95 group-hover:scale-100 transition-colors origin-top">
                                    @foreach($cat->children as $child)
                                        <a href="{{ route('user.category', $child->id) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:text-[#b85e3a] hover:bg-[#faf6f0] rounded-xl transition-colors whitespace-nowrap">
                                            <i class="fa-solid fa-hashtag text-orange-400/50 text-xs"></i> {{ $child->name }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Filter out exact duplicates if data is messy, otherwise render normally -->
                        @if(strtolower($cat->name) !== 'trang chủ' && strtolower($cat->name) !== 'liên hệ')
                            <a href="{{ route('user.category', $cat->id) }}" class="nav-link whitespace-nowrap px-3 2xl:px-4 py-2 rounded-full text-[14px] 2xl:text-[15px] font-bold {{ $isHomePage ? 'text-slate-200 hover:text-white hover:bg-white/15' : 'text-slate-700 hover:text-[#b85e3a] hover:bg-[#faf6f0]' }} transition-colors shrink-0">
                                {{ $cat->name }}
                            </a>
                        @endif
                    @endif
                @endforeach
                <a href="{{ route('contact') }}" class="nav-link whitespace-nowrap px-3 2xl:px-4 py-2 rounded-full text-[14px] 2xl:text-[15px] font-bold {{ $isHomePage ? 'text-slate-200 hover:text-white hover:bg-white/15' : 'text-slate-700 hover:text-[#b85e3a] hover:bg-[#faf6f0]' }} transition-colors shrink-0">Liên hệ</a>
            </nav>

            <!-- RIGHT ACTIONS -->
            <div class="flex items-center gap-3 md:gap-5 shrink-0 justify-end">
                
                <!-- Hotline (Hidden on very small screens) -->
                <a href="tel:1900888999" id="hotlineBadge" class="hidden lg:flex items-center gap-2 group {{ $isHomePage ? 'text-white' : 'text-slate-700' }} hover:text-[#b85e3a] transition-colors">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center {{ $isHomePage ? 'bg-white/15' : 'bg-slate-100 group-hover:bg-[#faf6f0]' }} transition-colors pointer-events-none">
                        <i class="fa-solid fa-phone-volume text-[13px] {{ $isHomePage ? '' : 'text-[#b85e3a]' }}"></i>
                    </div>
                    <div class="flex flex-col hidden xl:flex">
                        <span class="text-[10px] font-bold font-medium opacity-70">Tổng đài CSKH</span>
                        <span class="text-sm font-extrabold leading-tight">1900 888 999</span>
                    </div>
                </a>

                <!-- Cart Button -->
                @php
                    $cartSession = session('cart') ?? [];
                    $cartBadgeCount = 0;
                    foreach ($cartSession as $cItem) {
                        $cartBadgeCount += (int)($cItem['quantity'] ?? 1);
                    }
                @endphp
                <a href="{{ route('user.cart') }}" class="relative w-10 h-10 md:w-11 md:h-11 rounded-full border {{ $isHomePage ? 'bg-white/10 border-white/20 text-white hover:bg-white/25' : 'bg-white border-slate-200 shadow-sm text-slate-700 hover:bg-slate-50 hover:border-orange-200 hover:text-[#b85e3a]' }} flex items-center justify-center transition-colors cursor-pointer" title="Giỏ hàng">
                    <i class="fa-solid fa-cart-shopping text-[15px] md:text-base pointer-events-none"></i>
                    @if($cartBadgeCount > 0)
                        <span class="absolute -top-1 -right-1 w-4 h-4 md:w-5 md:h-5 rounded-full bg-[#b85e3a] text-[10px] md:text-xs font-bold flex items-center justify-center text-white pointer-events-none border-2 border-transparent">
                            {{ $cartBadgeCount }}
                        </span>
                    @endif
                </a>

                <!-- Dark / Light Mode Toggle Button -->
                <button type="button" class="theme-toggle-btn relative w-10 h-10 md:w-11 md:h-11 rounded-full border {{ $isHomePage ? 'bg-white/10 border-white/20 text-white hover:bg-white/25' : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 shadow-sm text-slate-700 dark:text-amber-400 hover:bg-slate-50 dark:hover:bg-slate-700' }} flex items-center justify-center transition-colors cursor-pointer" title="Chuyển đổi giao diện Sáng / Tối" aria-label="Toggle Dark Mode">
                    <i class="fa-solid fa-moon text-[15px] md:text-base dark:hidden pointer-events-none"></i>
                    <i class="fa-solid fa-sun text-[15px] md:text-base hidden dark:inline-block pointer-events-none text-amber-400"></i>
                </button>

                <!-- Notifications Bell -->
                @if(isset($notifications))
                    <div class="relative inline-block z-20" id="notificationDropdownTrigger">
                        <button id="notificationBtn" class="relative w-10 h-10 md:w-11 md:h-11 rounded-full border {{ $isHomePage ? 'bg-white/10 border-white/20 text-white hover:bg-white/25' : 'bg-white border-slate-200 shadow-sm text-slate-700 hover:bg-slate-50 hover:border-orange-200 hover:text-[#b85e3a]' }} flex items-center justify-center transition-colors cursor-pointer">
                            <i class="fa-regular fa-bell text-[15px] md:text-base pointer-events-none"></i>
                            @if(isset($unreadCount) && $unreadCount > 0)
                                <span class="absolute -top-1 -right-1 w-4 h-4 md:w-5 md:h-5 rounded-full bg-rose-500 text-[10px] md:text-xs font-bold flex items-center justify-center text-white pointer-events-none border-2 border-transparent">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </button>
                        
                        <!-- Notifications Dropdown -->
                        <div id="notificationDropdownMenu" class="absolute right-0 top-[120%] w-80 bg-white/95 backdrop-blur-xl border border-slate-200 rounded-3xl shadow-2xl opacity-0 invisible transition-colors duration-200 transform origin-top translate-y-2 z-50 text-slate-800">
                            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/80 rounded-t-3xl">
                                <h4 class="text-sm font-bold text-slate-800">Thông báo</h4>
                                @if(isset($unreadCount) && $unreadCount > 0)
                                    <span class="text-[11px] font-bold text-rose-600 bg-rose-100 px-2.5 py-1 rounded-full">{{ $unreadCount }} chưa đọc</span>
                                @endif
                            </div>
                            <div class="max-h-[360px] overflow-y-auto no-scrollbar pb-2">
                                @forelse($notifications as $notification)
                                    @php
                                        $notiOrderId = null;
                                        if (preg_match('/#(\d+)/', $notification->message . ' ' . $notification->title, $m)) {
                                            $notiOrderId = $m[1];
                                        }
                                        $notiActionUrl = null;
                                        if ($notiOrderId && (str_contains(mb_strtolower($notification->title . ' ' . $notification->message), 'thanh toán') || str_contains(mb_strtolower($notification->title . ' ' . $notification->message), 'cọc') || $notification->type === 'payment')) {
                                            $notiActionUrl = route('user.tour.deposit', $notiOrderId);
                                        } elseif ($notiOrderId) {
                                            $notiActionUrl = route('user.tours.booked');
                                        }
                                    @endphp
                                    <button type="button"
                                        class="notification-item-btn w-full text-left block p-4 border-b border-slate-50/50 hover:bg-[#faf6f0]/50 transition-colors {{ $notification->status === 'unread' ? 'bg-[#faf6f0]/30' : '' }}"
                                        data-id="{{ $notification->id }}"
                                        data-title="{{ $notification->title }}"
                                        data-message="{{ $notification->message }}"
                                        data-time="{{ $notification->created_at->diffForHumans() }}"
                                        data-read-url="{{ route('user.notifications.read', $notification->id) }}"
                                        data-action-url="{{ $notiActionUrl ?? '' }}"
                                        data-unread="{{ $notification->status === 'unread' ? '1' : '0' }}">
                                        <div class="flex gap-3.5">
                                            <div class="noti-icon w-10 h-10 rounded-full {{ $notification->status === 'unread' ? 'bg-orange-500 shadow-md shadow-xs text-white' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center shrink-0">
                                                <i class="fa-solid fa-bell text-sm"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="noti-title text-sm text-slate-800 {{ $notification->status === 'unread' ? 'font-bold' : 'font-medium' }}">
                                                    {{ $notification->title }}
                                                </p>
                                                <p class="text-[13px] text-slate-600 mt-1 leading-snug whitespace-normal break-words">
                                                    {{ $notification->message }}
                                                </p>
                                                <div class="flex items-center justify-between mt-1.5">
                                                    <span class="text-[10px] text-slate-400 font-medium">
                                                        {{ $notification->created_at->diffForHumans() }}
                                                    </span>
                                                    <span class="text-[10px] font-semibold text-[#863c20]">Xem chi tiết →</span>
                                                </div>
                                            </div>
                                        </div>
                                    </button>
                                @empty
                                    <div class="py-12 flex flex-col items-center justify-center text-slate-400">
                                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-3">
                                            <i class="fa-regular fa-bell-slash text-2xl"></i>
                                        </div>
                                        <p class="text-sm font-medium text-slate-500">Chưa có thông báo nào</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endif
                
                <!-- Authentication UI -->
                @guest('web')
                    <div class="pl-1 border-l border-white/20 ml-1 flex items-center">
                        <a href="{{ route('account') }}" class="px-5 py-2.5 md:px-6 md:py-2.5 rounded-full bg-white text-[#b85e3a] hover:bg-[#faf6f0] hover:text-orange-700 font-extrabold text-[13px] md:text-sm shadow-xl shadow-orange-900/10 hover:shadow-orange-900/20 hover:-translate-y-0.5 active:translate-y-0 transition-colors flex items-center gap-2 border border-slate-100 font-medium">
                            <i class="fa-solid fa-user-circle text-lg hidden sm:inline"></i> 
                            <span class="inline">Đăng Nhập</span>
                        </a>
                    </div>
                @endguest

                @auth('web')
                    <div class="relative group cursor-pointer inline-block z-10" id="userDropdownTrigger">
                        <div class="w-10 h-10 md:w-11 md:h-11 rounded-full overflow-hidden border-2 border-orange-400 hover:border-white transition-colors shadow-lg">
                            <img src="{{ Auth::user()->avatar_url }}" 
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=f97316&color=fff';" 
                                 alt="User Avatar" class="w-full h-full object-cover">
                        </div>
                        
                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 top-[110%] w-60 bg-white/95 backdrop-blur-xl border border-slate-200 rounded-3xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-colors duration-200 transform origin-top group-hover:translate-y-0 translate-y-3 z-50 overflow-hidden">
                            <div class="p-5 border-b border-slate-100 bg-slate-50/80">
                                <p class="text-sm font-extrabold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs font-medium text-slate-500 truncate mt-0.5">{{ Auth::user()->email }}</p>
                            </div>
                            <div class="p-3 flex flex-col gap-1">
                                <a href="{{ route('user.profile', Auth::id()) }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-600 hover:text-[#b85e3a] hover:bg-[#faf6f0] rounded-xl transition-colors">
                                    <div class="w-6 h-6 flex items-center justify-center bg-white rounded-md shadow-sm border border-slate-100 text-slate-400"><i class="fa-solid fa-user"></i></div> Thông tin cá nhân
                                </a>
                                <a href="{{ route('user.cart') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-600 hover:text-[#b85e3a] hover:bg-[#faf6f0] rounded-xl transition-colors">
                                    <div class="w-6 h-6 flex items-center justify-center bg-white rounded-md shadow-sm border border-slate-100 text-slate-400"><i class="fa-solid fa-cart-shopping"></i></div> Giỏ hàng của tôi
                                </a>
                                <a href="{{ route('user.tours.booked') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-600 hover:text-[#b85e3a] hover:bg-[#faf6f0] rounded-xl transition-colors">
                                    <div class="w-6 h-6 flex items-center justify-center bg-white rounded-md shadow-sm border border-slate-100 text-slate-400"><i class="fa-solid fa-clock-rotate-left"></i></div> Lịch sử đặt tour
                                </a>
                                <a href="{{ route('password.request') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm font-bold text-slate-600 hover:text-[#b85e3a] hover:bg-[#faf6f0] rounded-xl transition-colors">
                                    <div class="w-6 h-6 flex items-center justify-center bg-white rounded-md shadow-sm border border-slate-100 text-slate-400"><i class="fa-solid fa-shield-halved"></i></div> Đổi mật khẩu
                                </a>
                            </div>
                            <div class="p-3 border-t border-slate-100 bg-slate-50/50">
                                <form action="{{ route('user.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-bold text-rose-500 hover:text-white hover:bg-rose-500 rounded-xl transition-colors border border-rose-100 hover:border-transparent">
                                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endauth
                
                <button id="mobileMenuBtn" class="xl:hidden w-10 h-10 md:w-11 md:h-11 rounded-full border {{ $isHomePage ? 'bg-white/10 border-white/20 text-white hover:bg-white/25' : 'bg-white border-slate-200 text-slate-800 hover:bg-slate-50 hover:text-[#b85e3a]' }} flex items-center justify-center transition-colors shadow-sm">
                    <i class="fa-solid fa-bars text-[15px] md:text-base" id="mobileMenuIcon"></i>
                </button>
            </div>
        </div>

        <div id="mobileDrawer" class="hidden xl:hidden bg-white/95 backdrop-blur-2xl border-b border-slate-200 px-6 py-6 space-y-4 shadow-2xl text-slate-800 max-h-[80vh] overflow-y-auto">
            @auth('web')
                <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-2xl border border-slate-100 mb-2">
                    <img src="{{ Auth::user()->avatar_url }}" 
                         onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=f97316&color=fff';" 
                         class="w-12 h-12 rounded-full object-cover border-2 border-orange-500/20 shadow-sm" alt="Avatar">
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-slate-800 truncate text-sm">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            @endauth
            <a href="{{ url('/') }}" class="mobile-nav-link block text-base font-extrabold text-[#b85e3a] hover:text-orange-700 bg-[#faf6f0] px-4 py-3 rounded-xl border border-orange-100">
                <i class="fa-solid fa-house w-6 text-center mr-2"></i> Trang chủ
            </a>
            
            @foreach ($navCategories as $cat)
                @if($cat->children->count() > 0)
                    <div class="flex flex-col gap-1 border border-slate-100 bg-white rounded-xl overflow-hidden shadow-sm">
                        <div class="block text-base font-bold text-slate-700 hover:text-[#b85e3a] flex justify-between items-center px-4 py-3 bg-slate-50">
                            <span><i class="fa-solid fa-layer-group w-6 text-center text-slate-400 mr-2"></i> {{ $cat->name }}</span>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400"></i>
                        </div>
                        <div class="pl-12 pr-4 py-2 flex flex-col gap-3">
                            @foreach($cat->children as $child)
                                <a href="{{ route('user.category', $child->id) }}" class="mobile-nav-link block text-sm font-semibold text-slate-600 hover:text-[#b85e3a]">
                                    {{ $child->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    @if(strtolower($cat->name) !== 'trang chủ' && strtolower($cat->name) !== 'liên hệ')
                        <a href="{{ route('user.category', $cat->id) }}" class="mobile-nav-link block text-base font-bold text-slate-700 hover:text-[#b85e3a] px-4 py-3 bg-white rounded-xl border border-slate-100 shadow-sm">
                            <i class="fa-solid fa-cube w-6 text-center text-slate-400 mr-2"></i> {{ $cat->name }}
                        </a>
                    @endif
                @endif
            @endforeach
            
            <a href="{{ route('contact') }}" class="mobile-nav-link block text-base font-bold text-slate-700 hover:text-[#b85e3a] px-4 py-3 bg-white rounded-xl border border-slate-100 shadow-sm">
                <i class="fa-solid fa-headset w-6 text-center text-slate-400 mr-2"></i> Tư Vấn & Liên Hệ
            </a>

            <!-- Mobile Theme Switcher -->
            <button type="button" class="theme-toggle-btn w-full text-left text-base font-bold text-slate-700 dark:text-slate-200 hover:text-[#b85e3a] px-4 py-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-100 dark:border-slate-700 shadow-sm flex items-center justify-between transition-colors">
                <span class="flex items-center"><i class="fa-solid fa-circle-half-stroke w-6 text-center text-[#b85e3a] mr-2"></i> Giao diện Sáng / Tối</span>
                <span class="text-xs px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 font-semibold">Chuyển đổi</span>
            </button>
        </div>
    </header>

    <main class="w-full">
        @yield('home')
    </main>

    <footer class="bg-white text-slate-600 pt-16 pb-8 border-t border-slate-200 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-100">
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#863c20] flex items-center justify-center text-white shadow-xs">
                            <i class="fa-solid fa-compass text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold tracking-tight text-slate-900">Wanderlust</span>
                    </div>
                    <p class="text-sm text-slate-500 max-w-sm leading-relaxed">
                        Hệ sinh thái du lịch và trải nghiệm phong cách mới dành cho thế hệ trẻ. Khám phá cảnh sắc Việt Nam qua những góc nhìn chân thực, giàu cảm xúc và gắn kết cộng đồng.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="#" class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 hover:bg-[#faf6f0]0 hover:text-white flex items-center justify-center transition-colors"><i class="fa-brands fa-facebook-f text-sm"></i></a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 hover:bg-[#faf6f0]0 hover:text-white flex items-center justify-center transition-colors"><i class="fa-brands fa-instagram text-sm"></i></a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 hover:bg-[#faf6f0]0 hover:text-white flex items-center justify-center transition-colors"><i class="fa-brands fa-tiktok text-sm"></i></a>
                        <a href="#" class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 hover:bg-[#faf6f0]0 hover:text-white flex items-center justify-center transition-colors"><i class="fa-brands fa-youtube text-sm"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-slate-900 text-sm font-bold font-medium mb-4">Tour Nổi Bật</h4>
                    <ul class="space-y-2.5 text-sm">
                        @if(isset($hotTours) && $hotTours->count())
                            @foreach($hotTours->take(4) as $item)
                                <li><a href="{{ route('user.tourDetail.index', $item->id) }}" class="hover:text-[#b85e3a] transition-colors">{{ Str::limit($item->name, 28) }}</a></li>
                            @endforeach
                        @else
                            <li><a href="{{ route('user.tours') }}" class="hover:text-[#b85e3a] transition-colors">Tour Hà Giang Xe Máy</a></li>
                            <li><a href="{{ route('user.tours') }}" class="hover:text-[#b85e3a] transition-colors">Du Thuyền Vịnh Hạ Long</a></li>
                        @endif
                    </ul>
                </div>

                <div>
                    <h4 class="text-slate-900 text-sm font-bold font-medium mb-4">Điểm Đến Hot</h4>
                    <ul class="space-y-2.5 text-sm">
                        @if(isset($destinations) && $destinations->count())
                            @foreach($destinations->take(4) as $dest)
                                <li><a href="{{ route('user.destination', ['location' => $dest->end_location]) }}" class="hover:text-[#b85e3a] transition-colors">{{ $dest->end_location }}</a></li>
                            @endforeach
                        @else
                            <li><a href="{{ route('user.destination', ['location' => 'Đà Lạt']) }}" class="hover:text-[#b85e3a] transition-colors">Đà Lạt Mộng Mơ</a></li>
                            <li><a href="{{ route('user.destination', ['location' => 'Hội An']) }}" class="hover:text-[#b85e3a] transition-colors">Phố Cổ Hội An</a></li>
                        @endif
                    </ul>
                </div>

                <div>
                    <h4 class="text-slate-900 text-sm font-bold font-medium mb-4">Nhận Voucher 200k</h4>
                    <p class="text-xs text-slate-500 mb-3">Đăng ký email để nhận ưu đãi tour hè và cẩm nang phượt độc quyền hàng tuần.</p>
                    <form id="newsletterForm" class="space-y-2">
                        <input type="email" required placeholder="Nhập email của bạn..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-orange-500 focus:bg-white transition-colors">
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[#863c20] hover:bg-[#a34c2a] text-white font-bold text-xs transition-colors shadow-md shadow-xs">
                            Đăng Ký Ngay
                        </button>
                    </form>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>© {{ date('Y') }} Wanderlust Hành Trình Bản Sắc Co., Ltd. Giấy phép Lữ hành Quốc tế số 79-0128/TCDL-GP LHQT.</p>
                <div class="flex items-center gap-4">
                    <span class="hover:text-slate-600 cursor-pointer">Chính sách bảo mật</span>
                    <span>•</span>
                    <span class="hover:text-slate-600 cursor-pointer">Điều khoản sử dụng</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Quick Tour Booking Modal -->
    <div id="quickBookModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300">
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 sm:p-8 max-w-md w-full mx-4 shadow-2xl transform scale-95 transition-transform duration-300 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-orange-100 dark:bg-orange-950 text-[#b85e3a] dark:text-orange-400 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-bolt"></i>
                    </div>
                    <h4 class="font-extrabold text-slate-900 dark:text-white text-base">Giữ Chỗ & Nhận Báo Giá</h4>
                </div>
                <button onclick="closeBookModal()" class="w-8 h-8 rounded-full hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="py-4">
                <p class="text-xs text-slate-500 dark:text-slate-400 mb-1 font-medium">Tour đã chọn:</p>
                <div id="modalTourName" class="font-bold text-orange-700 dark:text-orange-300 text-sm bg-[#faf6f0] dark:bg-orange-950/60 border border-orange-200 dark:border-orange-800 px-3.5 py-2.5 rounded-xl mb-4">
                    Tour Hà Giang 3N2Đ
                </div>
                <form id="modalQuickForm" class="space-y-3">
                    <input type="hidden" id="quickTourInput" name="tour_name" value="">
                    <div>
                        <label for="quickUserName" class="text-xs font-bold text-slate-700 dark:text-slate-300 block mb-1">Tên khách hàng</label>
                        <input type="text" id="quickUserName" required placeholder="Họ và tên của bạn" value="{{ $user->name ?? '' }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-sm text-slate-800 dark:text-white placeholder-slate-400 focus:border-orange-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none">
                    </div>
                    <div>
                        <label for="quickUserPhone" class="text-xs font-bold text-slate-700 dark:text-slate-300 block mb-1">Số điện thoại / Zalo</label>
                        <input type="tel" id="quickUserPhone" required placeholder="09xx xxx xxx" value="{{ $user->phone ?? '' }}"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-sm text-slate-800 dark:text-white placeholder-slate-400 focus:border-orange-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none">
                    </div>
                    <div>
                        <label for="quickTravelDate" class="text-xs font-bold text-slate-700 dark:text-slate-300 block mb-1">Dự kiến ngày khởi hành</label>
                        <input type="date" id="quickTravelDate" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-sm text-slate-800 dark:text-white focus:border-orange-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none">
                    </div>
                    <button type="submit" class="w-full py-3.5 mt-2 rounded-xl bg-[#863c20] hover:bg-[#a34c2a] text-white font-extrabold text-sm shadow-lg shadow-xs transition-colors">
                        Xác Nhận Giữ Chỗ & Nhận Báo Giá
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div id="toastContainer" class="fixed bottom-6 right-6 z-50 flex flex-col gap-3 pointer-events-none"></div>

    <script>
        const heroVideos = {
    "hagiang": {
        "locationName": "Hà Giang",
        "title": "Chạm Vào Cực Bắc Kỳ Vĩ <span class=\"text-amber-300 font-extrabold\">Hà Giang</span>",
        "subtitle": "Lướt trên cung đèo Mã Pí Lèng huyền thoại, dong thuyền ngắm dòng Nho Quế màu ngọc bích và cảm nhận vẻ đẹp hùng vĩ của non sông.",
        "videoUrl": "https://assets.mixkit.co/videos/preview/mixkit-mountain-landscape-with-thick-white-clouds-40285-large.mp4",
        "poster": "https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80"
    },
    "phuquoc": {
        "locationName": "Phú Quốc",
        "title": "Thiên Đường Biển Đảo <span class=\"text-amber-300 font-extrabold\">Phú Quốc</span>",
        "subtitle": "Thưởng ngoạn làn nước lam ngọc quần đảo An Thới, trải nghiệm lặn ngắm san hô tự nhiên và hoàng hôn buông xuống đại dương.",
        "videoUrl": "https://assets.mixkit.co/videos/preview/mixkit-aerial-view-of-waves-crashing-on-a-rocky-shore-41484-large.mp4",
        "poster": "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1920&q=80"
    },
    "dalat": {
        "locationName": "Đà Lạt",
        "title": "Sương Mờ & Rừng Thông <span class=\"text-amber-300 font-extrabold\">Đà Lạt</span>",
        "subtitle": "Đón ánh bình minh xuyên qua ngàn thông Cầu Đất, tận hưởng tiết trời se lạnh trong lành và không gian nghỉ dưỡng thanh bình.",
        "videoUrl": "https://assets.mixkit.co/videos/preview/mixkit-forest-stream-in-the-sunlight-529-large.mp4",
        "poster": "https://images.unsplash.com/photo-1472214103451-9374bd1c798e?auto=format&fit=crop&w=1920&q=80"
    },
    "halong": {
        "locationName": "Hạ Long",
        "title": "Kỳ Quan Thiên Nhiên <span class=\"text-amber-300 font-extrabold\">Vịnh Hạ Long</span>",
        "subtitle": "Hành trình du thuyền 5 sao lướt qua hàng nghìn đảo đá vôi kỳ vĩ soi bóng mặt vịnh xanh thẳm, chèo kayak qua hang luồn nguyên sơ.",
        "videoUrl": "https://assets.mixkit.co/videos/preview/mixkit-boat-traveling-on-a-calm-sea-at-sunset-41457-large.mp4",
        "poster": "https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=1920&q=80"
    }
};

        const heroKeys = ['hagiang', 'phuquoc', 'dalat', 'halong'];
        let currentHeroIndex = 0;
        let heroAutoSlideTimer = null;

        function switchHeroVideo(key, isManual = false) {
            const data = heroVideos[key];

            currentHeroIndex = heroKeys.indexOf(key);

            const titleEl = document.getElementById('heroTitle');
            const subEl = document.getElementById('heroSubtitle');
            const videoEl = document.getElementById('heroVideo');

            document.querySelectorAll('.hero-switcher-btn').forEach(btn => {
                const btnKey = btn.getAttribute('data-hero-key') || '';
                const btnOnclick = btn.getAttribute('onclick') || '';
                if (btnKey === key || btnOnclick.includes(key)) {
                    btn.classList.add('active', 'bg-white', 'text-[#863c20]', 'shadow-sm');
                    btn.classList.remove('bg-transparent', 'text-slate-100');
                } else {
                    btn.classList.remove('active', 'bg-white', 'text-[#863c20]', 'shadow-sm');
                    btn.classList.add('bg-transparent', 'text-slate-100');
                }
            });

            if (titleEl) {
                titleEl.style.opacity = '0';
                titleEl.style.transform = 'translateY(8px)';
                setTimeout(() => {
                    titleEl.innerHTML = data.title;
                    titleEl.style.opacity = '1';
                    titleEl.style.transform = 'translateY(0)';
                }, 180);
            }

            if (subEl) {
                subEl.style.opacity = '0';
                subEl.style.transform = 'translateY(8px)';
                setTimeout(() => {
                    subEl.textContent = data.subtitle;
                    subEl.style.opacity = '1';
                    subEl.style.transform = 'translateY(0)';
                }, 180);
            }

            if (videoEl) {
                videoEl.poster = data.poster;
                if (data.videoUrl) {
                    const source = videoEl.querySelector('source');
                    if (source) {
                        source.src = data.videoUrl;
                    } else {
                        videoEl.src = data.videoUrl;
                    }
                    videoEl.load();
                    videoEl.play().catch(() => {});
                }
            }

            const actionLink = document.getElementById('heroDestActionLink');
            const actionText = document.getElementById('heroDestActionText');
            const searchInput = document.getElementById('searchDestination');

            if (actionLink && actionText && data.locationName) {
                actionLink.href = '/destination/' + encodeURIComponent(data.locationName);
                actionText.textContent = 'Xem ngay các tour tại ' + data.locationName;
            }
            if (searchInput && data.locationName) {
                searchInput.value = data.locationName;
            }

            if (isManual) {
                startHeroAutoSlide();
            }
        }

        function startHeroAutoSlide() {
            if (heroAutoSlideTimer) clearInterval(heroAutoSlideTimer);
            heroAutoSlideTimer = setInterval(() => {
                currentHeroIndex = (currentHeroIndex + 1) % heroKeys.length;
                switchHeroVideo(heroKeys[currentHeroIndex], false);
            }, 4500);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const heroSection = document.getElementById('hero');
            if (heroSection) {
                startHeroAutoSlide();
                heroSection.addEventListener('mouseenter', () => {
                    if (heroAutoSlideTimer) clearInterval(heroAutoSlideTimer);
                });
                heroSection.addEventListener('mouseleave', () => {
                    startHeroAutoSlide();
                });
            }
        });

        const toggleVideoPlayBtn = document.getElementById('toggleVideoPlayBtn');
        if (toggleVideoPlayBtn) {
            const video = document.getElementById('heroVideo');
            const icon = document.getElementById('playIcon');
            const text = document.getElementById('playText');

            function syncVideoBtn() {
                if (!video) return;
                if (video.paused) {
                    if (icon) icon.className = 'fa-solid fa-play';
                    if (text) text.textContent = 'Phát video';
                } else {
                    if (icon) icon.className = 'fa-solid fa-pause';
                    if (text) text.textContent = 'Dừng video';
                }
            }

            if (video) {
                video.addEventListener('play', syncVideoBtn);
                video.addEventListener('pause', syncVideoBtn);
                video.addEventListener('loadeddata', syncVideoBtn);
            }

            toggleVideoPlayBtn.addEventListener('click', () => {
                if (!video) return;
                if (video.paused) {
                    video.play().catch(() => {});
                } else {
                    video.pause();
                }
            });
        }

        window.addEventListener('scroll', () => {
            const isHomePage = {{ request()->routeIs('user.home') ? 'true' : 'false' }};
            if (!isHomePage) return;

            const header = document.getElementById('mainHeader');
            const logoText = document.getElementById('logoText');
            const logoSubtext = document.getElementById('logoSubtext');
            const mainNav = document.getElementById('mainNav');
            const hotlineBadge = document.getElementById('hotlineBadge');
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const notificationBtn = document.getElementById('notificationBtn');
            if (!header) return;
      
            if (window.scrollY > 60) {
              header.classList.remove('bg-transparent', 'border-white/10');
              header.classList.add('bg-white', 'shadow-md', 'border-slate-200');
      
              if (logoText) {
                logoText.classList.remove('text-white');
                logoText.classList.add('text-slate-900');
              }
              if (logoSubtext) {
                logoSubtext.classList.remove('text-slate-300');
                logoSubtext.classList.add('text-slate-500');
              }
              if (mainNav) {
                mainNav.querySelectorAll('.nav-link').forEach(link => {
                    link.classList.remove('text-slate-200', 'text-white', 'hover:text-white', 'hover:bg-white/15');
                    link.classList.add('text-slate-700', 'hover:text-[#b85e3a]', 'hover:bg-[#faf6f0]');
                });
              }
              if (hotlineBadge) {
                hotlineBadge.classList.remove('text-white');
                hotlineBadge.classList.add('text-slate-700');
                const iconBox = hotlineBadge.firstElementChild;
                if(iconBox) {
                    iconBox.classList.remove('bg-white/15');
                    iconBox.classList.add('bg-slate-100', 'group-hover:bg-[#faf6f0]');
                    const icon = iconBox.firstElementChild;
                    if(icon) icon.classList.add('text-[#b85e3a]');
                }
              }
              if (mobileMenuBtn) {
                mobileMenuBtn.classList.remove('text-white', 'bg-white/10', 'border-white/20', 'hover:bg-white/25');
                mobileMenuBtn.classList.add('text-slate-800', 'bg-white', 'border-slate-200', 'hover:bg-slate-50', 'hover:text-[#b85e3a]');
              }
              if (notificationBtn) {
                notificationBtn.classList.remove('text-white', 'bg-white/10', 'border-white/20', 'hover:bg-white/25');
                notificationBtn.classList.add('text-slate-700', 'bg-white', 'border-slate-200', 'hover:bg-slate-50', 'hover:border-orange-200', 'hover:text-[#b85e3a]');
              }
            } else {
              header.classList.add('bg-transparent', 'border-white/10');
              header.classList.remove('bg-white', 'shadow-md', 'border-slate-200');
      
              if (logoText) {
                logoText.classList.add('text-white');
                logoText.classList.remove('text-slate-900');
              }
              if (logoSubtext) {
                logoSubtext.classList.add('text-slate-300');
                logoSubtext.classList.remove('text-slate-500');
              }
              if (mainNav) {
                mainNav.querySelectorAll('.nav-link').forEach(link => {
                    link.classList.add('text-slate-200', 'hover:text-white', 'hover:bg-white/15');
                    link.classList.remove('text-slate-700', 'hover:text-[#b85e3a]', 'hover:bg-[#faf6f0]');
                });
              }
              if (hotlineBadge) {
                hotlineBadge.classList.add('text-white');
                hotlineBadge.classList.remove('text-slate-700');
                const iconBox = hotlineBadge.firstElementChild;
                if(iconBox) {
                    iconBox.classList.add('bg-white/15');
                    iconBox.classList.remove('bg-slate-100', 'group-hover:bg-[#faf6f0]');
                    const icon = iconBox.firstElementChild;
                    if(icon) icon.classList.remove('text-[#b85e3a]');
                }
              }
              if (mobileMenuBtn) {
                mobileMenuBtn.classList.add('text-white', 'bg-white/10', 'border-white/20', 'hover:bg-white/25');
                mobileMenuBtn.classList.remove('text-slate-800', 'bg-white', 'border-slate-200', 'hover:bg-slate-50', 'hover:text-[#b85e3a]');
              }
              if (notificationBtn) {
                notificationBtn.classList.add('text-white', 'bg-white/10', 'border-white/20', 'hover:bg-white/25');
                notificationBtn.classList.remove('text-slate-700', 'bg-white', 'border-slate-200', 'hover:bg-slate-50', 'hover:border-orange-200', 'hover:text-[#b85e3a]');
              }
            }
        });

        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileDrawer = document.getElementById('mobileDrawer');
        const mobileMenuIcon = document.getElementById('mobileMenuIcon');
        if (mobileMenuBtn && mobileDrawer) {
            mobileMenuBtn.addEventListener('click', () => {
                const isHidden = mobileDrawer.classList.contains('hidden');
                if (isHidden) {
                    mobileDrawer.classList.remove('hidden');
                    if (mobileMenuIcon) mobileMenuIcon.className = 'fa-solid fa-xmark text-lg';
                } else {
                    mobileDrawer.classList.add('hidden');
                    if (mobileMenuIcon) mobileMenuIcon.className = 'fa-solid fa-bars text-lg';
                }
            });

            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    mobileDrawer.classList.add('hidden');
                    if (mobileMenuIcon) mobileMenuIcon.className = 'fa-solid fa-bars text-lg';
                });
            });
        }

        async function fetchWeather(city, activeButton = null) {
            try {
                const response = await fetch(`/weather/ajax?city=${encodeURIComponent(city)}`);
                const data = await response.json().catch(() => ({}));
                if (!response.ok || data.error) {
                    showToast(data.message || 'Không tìm thấy thông tin thời tiết cho điểm đến này', 'warning');
                    return;
                }

                // Update active tab buttons
                document.querySelectorAll('.weather-tab-btn').forEach(b => {
                    b.classList.remove('active', 'bg-[#863c20]', 'text-white', 'shadow-xs', 'font-bold');
                    b.classList.add('text-slate-700', 'dark:text-slate-300', 'font-medium');
                });
                const matchedBtn = activeButton || Array.from(document.querySelectorAll('.weather-tab-btn')).find(
                    b => (b.getAttribute('data-loc') || '').toLowerCase() === city.toLowerCase()
                );
                if (matchedBtn) {
                    matchedBtn.classList.add('active', 'bg-[#863c20]', 'text-white', 'shadow-xs', 'font-bold');
                    matchedBtn.classList.remove('text-slate-700', 'dark:text-slate-300', 'font-medium');
                }

                // Update DOM elements using data.current
                if (data.current) {
                    const tempEl = document.getElementById('weatherTemp');
                    if (tempEl) tempEl.textContent = (data.current.temp ?? 0) + '°C';
                    const cityEl = document.getElementById('weatherCity');
                    if (cityEl) cityEl.textContent = data.current.city + ', Việt Nam';
                    const statusEl = document.getElementById('weatherStatusText');
                    if (statusEl) statusEl.textContent = data.current.desc || 'Se lạnh, sương mù nhẹ';
                    const humidityEl = document.getElementById('weatherHumidity');
                    if (humidityEl && data.current.humidity !== undefined) humidityEl.textContent = data.current.humidity + '%';
                    const windEl = document.getElementById('weatherWind');
                    if (windEl && data.current.wind !== undefined) windEl.textContent = data.current.wind + ' km/h';
                    
                    // Update advice & score
                    if (data.current.advice) {
                        const adviceEl = document.getElementById('weatherAdvice');
                        if (adviceEl) adviceEl.textContent = data.current.advice;
                    }
                    if (data.current.scoreText) {
                        const scoreEl = document.getElementById('weatherScore');
                        if (scoreEl) scoreEl.textContent = data.current.scoreText;
                    }
                }

                // Update forecast
                if (data.forecast && data.forecast.length > 0) {
                    const forecastContainer = document.getElementById('forecastContainer');
                    if (forecastContainer) {
                        forecastContainer.innerHTML = '';
                        data.forecast.forEach(day => {
                            forecastContainer.innerHTML += `
                                <div class="p-3.5 rounded-xl bg-[#faf8f5] dark:bg-[#151719] border border-[#e8dfd1] dark:border-[#2b3239] text-center">
                                    <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">${day.date}</p>
                                    <p class="font-serif text-2xl font-bold text-slate-900 dark:text-white">${day.temp}°C</p>
                                    <span class="text-[10px] text-slate-400 mt-0.5 block">${day.desc || 'Nắng ráo'}</span>
                                </div>
                            `;
                        });
                    }
                }
            } catch (error) {
                console.error("Lỗi lấy thời tiết:", error);
                showToast('Lỗi kết nối khi lấy dữ liệu thời tiết', 'warning');
            }
        }

        document.querySelectorAll('.weather-tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const loc = btn.getAttribute('data-loc');
                fetchWeather(loc, btn);
            });
        });

        const weatherForm = document.getElementById('weatherSearchForm');
        if (weatherForm) {
            weatherForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const city = document.getElementById('weatherCityInput').value.trim();
                const submitBtn = weatherForm.querySelector('button[type="submit"]');
                const icon = submitBtn.innerHTML;
                
                if (city) {
                    submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
                    submitBtn.disabled = true;
                    
                    fetchWeather(city).finally(() => {
                        submitBtn.innerHTML = icon;
                        submitBtn.disabled = false;
                    });
                }
            });
        }

        const searchInput = document.getElementById('searchDestination');
        const clearSearchBtn = document.getElementById('clearSearchBtn');

        if (searchInput && clearSearchBtn) {
            searchInput.addEventListener('input', () => {
                clearSearchBtn.classList.toggle('hidden', searchInput.value.trim().length === 0);
            });
            clearSearchBtn.addEventListener('click', () => {
                searchInput.value = '';
                clearSearchBtn.classList.add('hidden');
                searchInput.focus();
            });
        }

        document.querySelectorAll('.quick-tag').forEach(tag => {
            tag.addEventListener('click', () => {
                const query = tag.getAttribute('data-query');
                if (searchInput) {
                    searchInput.value = query;
                    if (clearSearchBtn) clearSearchBtn.classList.remove('hidden');
                    const form = document.getElementById('tourSearchForm');
                    if (form) form.submit();
                }
            });
        });

        function bookTourQuick(tourName) {
            const modal = document.getElementById('quickBookModal');
            const nameEl = document.getElementById('modalTourName');
            const inputEl = document.getElementById('quickTourInput');
            if (nameEl) nameEl.textContent = tourName;
            if (inputEl) inputEl.value = tourName;
            if (modal) {
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modal.querySelector('.transform')?.classList.replace('scale-95', 'scale-100');
            }
        }

        function closeBookModal() {
            const modal = document.getElementById('quickBookModal');
            if (modal) {
                modal.classList.add('opacity-0', 'pointer-events-none');
                modal.querySelector('.transform')?.classList.replace('scale-100', 'scale-95');
            }
        }

        const modalQuickForm = document.getElementById('modalQuickForm');
        if (modalQuickForm) {
            modalQuickForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const userName = document.getElementById('quickUserName')?.value || '';
                closeBookModal();
                showToast(`Cảm ơn ${userName}! Chuyên viên sẽ gọi báo giá ưu đãi trong 5 phút.`, 'success');
                modalQuickForm.reset();
            });
        }

        const newsletterForm = document.getElementById('newsletterForm');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', (e) => {
                e.preventDefault();
                showToast('🎉 Đăng ký thành công! Mã voucher 200k đã được gửi về email của bạn.', 'success');
                newsletterForm.reset();
            });
        }

        function showToast(message, type = 'info') {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const toast = document.createElement('div');
            toast.className = 'pointer-events-auto px-4 py-3 rounded-2xl bg-white/95 backdrop-blur-xl border border-slate-200 text-slate-800 text-xs font-semibold shadow-xl flex items-center gap-3 transform translate-y-3 opacity-0 transition-colors duration-200';
            const icon = type === 'success' 
                ? '<i class="fa-solid fa-circle-check text-[#b85e3a] text-sm"></i>' 
                : (type === 'warning' ? '<i class="fa-solid fa-triangle-exclamation text-amber-500 text-sm"></i>' : '<i class="fa-solid fa-circle-info text-cyan-600 text-sm"></i>');
            toast.innerHTML = `${icon}<span>${message}</span>`;
            container.appendChild(toast);
            requestAnimationFrame(() => toast.classList.remove('translate-y-3', 'opacity-0'));
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 3500);
        }

        // Notification Toggle Logic
        document.addEventListener('DOMContentLoaded', () => {
            const trigger = document.getElementById('notificationDropdownTrigger');
            const menu = document.getElementById('notificationDropdownMenu');
            if (trigger && menu) {
                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isHidden = menu.classList.contains('opacity-0');
                    if (isHidden) {
                        menu.classList.remove('opacity-0', 'invisible', 'translate-y-2');
                        menu.classList.add('opacity-100', 'translate-y-0');
                    } else {
                        menu.classList.add('opacity-0', 'invisible', 'translate-y-2');
                        menu.classList.remove('opacity-100', 'translate-y-0');
                    }
                });

                document.addEventListener('click', (e) => {
                    if (!trigger.contains(e.target)) {
                        menu.classList.add('opacity-0', 'invisible', 'translate-y-2');
                        menu.classList.remove('opacity-100', 'translate-y-0');
                    }
                });
            }
        });
    </script>

    <!-- Global Floating Theme Toggle Button -->
    <button type="button" class="theme-toggle-btn fixed bottom-6 left-6 z-50 w-12 h-12 rounded-full bg-white dark:bg-slate-800 text-slate-700 dark:text-amber-400 shadow-2xl border border-slate-200 dark:border-slate-700 flex items-center justify-center transition-colors duration-200 hover:scale-110 active:scale-95 group focus:outline-none" title="Chuyển đổi giao diện Sáng / Tối" aria-label="Toggle Theme">
        <i class="fa-solid fa-moon text-lg dark:hidden group-hover:rotate-12 transition-transform"></i>
        <i class="fa-solid fa-sun text-lg hidden dark:inline-block text-amber-400 group-hover:rotate-45 transition-transform"></i>
    </button>

    <!-- Quick Hotline Floating Button -->
    <a href="tel:1900888999" class="fixed bottom-28 md:bottom-32 right-7 lg:right-9 z-40 w-12 h-12 rounded-full bg-[#863c20] text-white shadow-xl shadow-orange-500/30 flex items-center justify-center transition-colors duration-200 hover:scale-110 active:scale-95 group" title="Gọi Hotline Tư Vấn 1900 888 999" aria-label="Hotline Tư Vấn">
        <i class="fa-solid fa-phone-volume text-lg group-hover:rotate-12 transition-transform"></i>
        <div class="absolute right-[125%] whitespace-nowrap bg-slate-900 text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-xl opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
            Hotline 24/7: 1900 888 999
            <div class="absolute top-1/2 -translate-y-1/2 -right-1 w-2 h-2 bg-slate-900 rotate-45"></div>
        </div>
    </a>

    <!-- Travel Concierge Widget (Human Consultant) -->
    <div id="aiChatbotWidget" class="fixed bottom-6 right-6 lg:right-8 z-50 font-sans">
        <!-- Concierge Toggle Button -->
        <button id="chatbotToggleBtn" class="relative group outline-none focus:outline-none transition-transform hover:scale-105" aria-label="Tư Vấn Trực Tuyến">
            <div class="relative w-14 h-14 md:w-16 md:h-16 rounded-full shadow-xl overflow-hidden bg-[#863c20] text-white border-2 border-white flex items-center justify-center cursor-pointer">
                <i class="fa-solid fa-headset text-xl md:text-2xl"></i>
            </div>
            <!-- Online status green dot -->
            <span class="absolute top-0 right-0 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full flex items-center justify-center pointer-events-none"></span>
            <!-- Tooltip -->
            <div class="absolute right-[120%] bottom-1/2 translate-y-1/2 whitespace-nowrap bg-[#121518] text-white text-xs font-medium px-3 py-1.5 rounded-lg shadow-lg opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                Tư Vấn Lữ Hành 24/7
                <div class="absolute top-1/2 -translate-y-1/2 -right-1 w-2 h-2 bg-[#121518] rotate-45"></div>
            </div>
        </button>

        <!-- Chat Window -->
        <div id="chatbotWindow" class="absolute bottom-[85px] md:bottom-[95px] right-0 w-[340px] md:w-[380px] h-[520px] max-h-[75vh] bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl shadow-2xl flex flex-col overflow-hidden opacity-0 translate-y-10 scale-95 pointer-events-none transition-colors duration-200 origin-bottom-right z-50">
            <!-- Header -->
            <div class="bg-[#863c20] p-4 text-white flex items-center justify-between shrink-0 shadow-sm relative z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/15 rounded-full flex items-center justify-center text-white">
                        <i class="fa-solid fa-headset text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-serif font-bold text-sm leading-tight">Chuyên Viên Tư Vấn Lữ Hành</h4>
                        <p class="text-[11px] text-amber-100 flex items-center gap-1.5 mt-0.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block"></span>
                            <span>Trực tuyến • Phản hồi ngay</span>
                        </p>
                    </div>
                </div>
                <button id="chatbotCloseBtn" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-chevron-down text-sm"></i>
                </button>
            </div>

            <!-- Chat Messages Area -->
            <div id="chatbotMessages" class="flex-1 overflow-y-auto p-4 bg-[#f8fafc] dark:bg-slate-900 space-y-4 text-[13px] md:text-sm no-scrollbar scroll-smooth">
                <!-- Bot Greeting Message -->
                <div class="flex gap-2.5 max-w-[92%]">
                    <div class="w-8 h-8 rounded-full bg-[#faf6f0] dark:bg-[#231b17] flex items-center justify-center shrink-0 border border-[#e8dfd1] dark:border-[#4a2818] shadow-xs mt-0.5">
                        <i class="fa-solid fa-user-tie text-xs text-[#863c20] dark:text-[#cf8a6e]"></i>
                    </div>
                    <div class="bg-white dark:bg-slate-800 px-4 py-2.5 rounded-xl rounded-tl-none border border-slate-200 dark:border-slate-700 shadow-xs text-slate-800 dark:text-slate-100 text-xs sm:text-sm leading-relaxed">
                        Kính chào Quý khách! 👋 Em là chuyên viên hỗ trợ lữ hành của <b>Wanderlust</b>. Quý khách đang lên kế hoạch khám phá điểm đến nào hay cần hỗ trợ giữ chỗ tour, em sẵn sàng tư vấn chi tiết ngay ạ!
                    </div>
                </div>

            </div>

            <!-- Input Area -->
            <div class="bg-white dark:bg-slate-800 p-3 border-t border-slate-100 dark:border-slate-700 shrink-0 relative z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.02)]">
                <form id="chatbotForm" class="flex items-center gap-2 relative">
                    <input type="text" id="chatbotInput" placeholder="Nhập câu hỏi tại đây..." autocomplete="off"
                        class="flex-1 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 px-4 py-2.5 rounded-full text-[13px] md:text-sm text-slate-800 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-orange-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none transition-colors pr-12">
                    <button type="submit" class="absolute right-1 top-1 bottom-1 w-9 h-9 rounded-full bg-[#863c20] hover:bg-[#a34c2a] text-white flex items-center justify-center transition-colors shadow-md shadow-xs active:scale-95">
                        <i class="fa-solid fa-paper-plane text-xs pr-0.5 pt-0.5"></i>
                    </button>
                </form>
                <div class="text-[9px] text-center text-slate-400 dark:text-slate-500 mt-2.5 font-semibold flex flex-col items-center justify-center gap-0.5">
                    <span>Wanderlust Travel Vietnam • Hỗ trợ tư vấn lịch trình chuyên nghiệp</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Chatbot Javascript Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('chatbotToggleBtn');
            const closeBtn = document.getElementById('chatbotCloseBtn');
            const chatWindow = document.getElementById('chatbotWindow');
            const chatForm = document.getElementById('chatbotForm');
            const chatInput = document.getElementById('chatbotInput');
            const messagesContainer = document.getElementById('chatbotMessages');

            let isOpen = false;

            // Mở / Đóng cửa sổ Chat
            function toggleChat() {
                isOpen = !isOpen;
                if(isOpen) {
                    chatWindow.classList.remove('opacity-0', 'translate-y-10', 'scale-95', 'pointer-events-none');
                    chatWindow.classList.add('opacity-100', 'translate-y-0', 'scale-100', 'pointer-events-auto');
                    // Tắt dấu chấm đỏ thông báo
                    const dot = toggleBtn.querySelector('.bg-rose-500');
                    if(dot) dot.style.display = 'none';
                    // Focus input sau khi anim xong
                    setTimeout(() => chatInput.focus(), 300);
                } else {
                    chatWindow.classList.add('opacity-0', 'translate-y-10', 'scale-95', 'pointer-events-none');
                    chatWindow.classList.remove('opacity-100', 'translate-y-0', 'scale-100', 'pointer-events-auto');
                }
            }

            toggleBtn.addEventListener('click', toggleChat);
            closeBtn.addEventListener('click', toggleChat);

            // Hàm tạo render HTML cho tin nhắn UI
            function appendMessage(text, sender = 'user') {
                const msgDiv = document.createElement('div');
                
                if (sender === 'user') {
                    msgDiv.className = 'flex gap-2.5 max-w-[92%] ml-auto justify-end';
                    msgDiv.innerHTML = `
                        <div class="bg-[#863c20] px-4 py-2.5 rounded-2xl rounded-tr-none shadow-md shadow-xs text-white leading-relaxed break-words font-medium">
                            ${text}
                        </div>
                    `;
                } else if (sender === 'bot') {
                    msgDiv.className = 'flex gap-2.5 max-w-[92%]';
                    // Format text from bot (bold, line breaks)
                    let formattedText = text.replace(/\\n/g, '<br>').replace(/\*\*(.*?)\*\*/g, '<b>$1</b>');
                    // Format markdown links into clickable buttons
                    formattedText = formattedText.replace(/\[([^\]]+)\]\((https?:\/\/[^\)]+|\/[^\)]+)\)/g, '<a href="$2" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 my-1.5 rounded-lg bg-[#863c20] hover:bg-[#a34c2a] text-white font-bold text-xs shadow-xs transition-colors"><i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i> $1</a>');
                    msgDiv.innerHTML = `
                        <div class="w-8 h-8 rounded-full bg-orange-100 dark:bg-orange-950 flex items-center justify-center shrink-0 border border-orange-200 dark:border-orange-800 shadow-sm mt-0.5">
                            <i class="fa-solid fa-user-tie text-xs text-[#863c20] dark:text-[#cf8a6e]"></i>
                        </div>
                        <div class="bg-white dark:bg-slate-800 px-4 py-2.5 rounded-2xl rounded-tl-none border border-slate-200 dark:border-slate-700 shadow-sm text-slate-800 dark:text-slate-100 leading-relaxed break-words">
                            ${formattedText}
                        </div>
                    `;
                } else if (sender === 'loading') {
                    msgDiv.className = 'flex gap-2.5 max-w-[92%] bot-typing';
                    msgDiv.innerHTML = `
                        <div class="w-8 h-8 rounded-full bg-orange-100 dark:bg-orange-950 flex items-center justify-center shrink-0 border border-orange-200 dark:border-orange-800 shadow-sm mt-0.5">
                            <i class="fa-solid fa-user-tie text-xs text-[#863c20] dark:text-[#cf8a6e]"></i>
                        </div>
                        <div class="bg-white dark:bg-slate-800 px-4 py-3.5 rounded-2xl rounded-tl-none border border-slate-200 dark:border-slate-700 shadow-sm flex items-center gap-1.5">
                            <div class="w-1.5 h-1.5 bg-orange-400 dark:bg-orange-400 rounded-full animate-bounce [animation-delay:-0.3s]"></div>
                            <div class="w-1.5 h-1.5 bg-rose-400 dark:bg-rose-400 rounded-full animate-bounce [animation-delay:-0.15s]"></div>
                            <div class="w-1.5 h-1.5 bg-amber-400 dark:bg-amber-400 rounded-full animate-bounce"></div>
                        </div>
                    `;
                }

                messagesContainer.appendChild(msgDiv);
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
                return msgDiv;
            }

            // Bắt sự kiện Gửi tin nhắn
            chatForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const text = chatInput.value.trim();
                if(!text) return;

                // 1. Gắn tin nhắn User
                appendMessage(text, 'user');
                chatInput.value = '';

                // 2. Gắn icon Loading của Bot chờ
                const loadingDiv = appendMessage('', 'loading');

                // 3. Gửi request REST API tới route chat hiện tại của Laravel
                try {
                    const token = document.querySelector('meta[name="csrf-token"]');
                    const headers = { 'Content-Type': 'application/json' };
                    if(token) headers['X-CSRF-TOKEN'] = token.getAttribute('content');

                    const response = await fetch('/api/chat', {
                        method: 'POST',
                        headers: headers,
                        body: JSON.stringify({ message: text }) // Payload text
                    });
                    
                    loadingDiv.remove();

                    if (!response.ok) throw new Error('API Request Failed');
                    
                    // Parse Response 
                    try {
                        const data = await response.json();
                        // Trích xuất reply hoặc message
                        const botReply = data.reply || data.message || data.response || "Rất tiếc hệ thống AI gặp lỗi trả về nội dung trống.";
                        appendMessage(botReply, 'bot');
                    } catch(jsonError) {
                         // Nếu API không trả về json (bị lỗi server html)
                         console.error(jsonError);
                         appendMessage("WanderBot AI hiện đang bảo trì và nâng cấp. Phiền bạn liên hệ Tổng đài CSKH nhé!", 'bot');
                    }

                } catch (error) {
                    loadingDiv.remove();
                    console.error("Chat Error:", error);
                    appendMessage("WanderBot AI hiện đang không thể kết nối tới máy chủ. Xin vui lòng thử lại sau!", 'bot');
                }
            });
        });

        // Global Theme Switcher
        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }
        document.querySelectorAll('.theme-toggle-btn').forEach(btn => {
            btn.addEventListener('click', toggleTheme);
        });

        // Notification Detail Modal (đọc đầy đủ nội dung trước khi chuyển sang thanh toán)
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('notificationDetailModal');
            if (!modal) return;
            const titleEl = document.getElementById('notiModalTitle');
            const msgEl = document.getElementById('notiModalMessage');
            const timeEl = document.getElementById('notiModalTime');
            const actionLink = document.getElementById('notiModalActionLink');
            const closeBtns = modal.querySelectorAll('[data-close-noti-modal]');

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            closeBtns.forEach(btn => btn.addEventListener('click', closeModal));
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });

            document.querySelectorAll('.notification-item-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    titleEl.textContent = btn.dataset.title || 'Thông báo';
                    msgEl.textContent = btn.dataset.message || '';
                    timeEl.textContent = btn.dataset.time || '';

                    const actionUrl = btn.dataset.actionUrl || '';
                    if (actionUrl) {
                        actionLink.href = actionUrl;
                        actionLink.classList.remove('hidden');
                    } else {
                        actionLink.classList.add('hidden');
                    }

                    // Đóng dropdown thông báo nếu đang mở
                    const dropdown = document.getElementById('notificationDropdownMenu');
                    if (dropdown) {
                        dropdown.classList.add('opacity-0', 'invisible');
                        dropdown.classList.remove('opacity-100', 'visible');
                    }

                    modal.classList.remove('hidden');
                    modal.classList.add('flex');

                    // Đánh dấu đã đọc ngầm qua AJAX
                    if (btn.dataset.unread === '1' && btn.dataset.readUrl) {
                        btn.dataset.unread = '0';
                        btn.classList.remove('bg-[#faf6f0]/30');
                        const icon = btn.querySelector('.noti-icon');
                        if (icon) {
                            icon.classList.remove('bg-orange-500', 'text-white', 'shadow-md', 'shadow-xs');
                            icon.classList.add('bg-slate-100', 'text-slate-400');
                        }
                        const title = btn.querySelector('.noti-title');
                        if (title) {
                            title.classList.remove('font-bold');
                            title.classList.add('font-medium');
                        }
                        fetch(btn.dataset.readUrl, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                        }).catch(() => {});
                    }
                });
            });
        });
    </script>

    <!-- Notification Detail Modal -->
    <div id="notificationDetailModal" class="hidden fixed inset-0 z-[9999] items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white dark:bg-[#1a1e22] rounded-3xl max-w-md w-full shadow-2xl border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-800 flex items-start justify-between gap-3 bg-[#faf6f0] dark:bg-[#231b17]">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#863c20] text-white flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-bell text-sm"></i>
                    </div>
                    <div>
                        <h3 id="notiModalTitle" class="text-base font-bold text-slate-900 dark:text-white leading-snug">Thông báo</h3>
                        <span id="notiModalTime" class="text-[11px] text-slate-500 dark:text-slate-400"></span>
                    </div>
                </div>
                <button type="button" data-close-noti-modal class="w-8 h-8 rounded-full hover:bg-black/5 dark:hover:bg-white/10 text-slate-500 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="p-5">
                <p id="notiModalMessage" class="text-sm text-slate-700 dark:text-slate-200 leading-relaxed whitespace-pre-line break-words"></p>
            </div>
            <div class="px-5 pb-5 pt-2 flex items-center justify-end gap-2.5">
                <button type="button" data-close-noti-modal class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition-colors">
                    Đóng
                </button>
                <a id="notiModalActionLink" href="#" class="hidden px-4 py-2.5 rounded-xl bg-[#863c20] hover:bg-[#a34c2a] text-white text-xs font-bold transition-colors inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Đi tới thanh toán</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>