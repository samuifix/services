<!DOCTYPE html>
<html lang="{{get_user_lang()}}" dir="{{get_user_lang_direction()}}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {!! render_favicon_by_id(get_static_option('site_favicon')) !!}
    
    @php
        $custom_body_font_get = \App\CustomFontImport::select('status','file','path')->where('status', 1)->latest()->first();
        $custom_heading_font_get = \App\CustomFontImport::select('status','file','path')->where('status', 2)->latest()->first();
    @endphp
    
    @if(!empty($custom_body_font_get) || !empty($custom_heading_font_get))
        <style>
            @font-face {
                font-family: {{optional($custom_heading_font_get)->file}};
                src: url('{{optional($custom_heading_font_get)->path}}') format('woff');
                font-weight: normal;
                font-style: normal;
                font-display: swap;
            }
            @font-face {
                font-family: {{optional($custom_body_font_get)->file}};
                src: url('{{optional($custom_body_font_get)->path}}') format('woff');
                font-weight: normal;
                font-style: normal;
                font-display: swap;
            }
            :root {
                --heading-font: '{{optional($custom_heading_font_get)->file}}', sans-serif !important;
                --body-font: '{{optional($custom_body_font_get)->file}}', sans-serif !important;
            }
        </style>
    @else
        {!! load_google_fonts() !!}
    @endif

    <!-- Resource Hints for Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    
    <!-- Tailwind CSS - Using CDN for now (build process requires PostCSS 8 compatibility) -->
    @php
        // Check if compiled CSS exists
        $tailwindCssPath = public_path('css/tailwind.css');
        $useCdn = !file_exists($tailwindCssPath);
        
        if (!$useCdn) {
            $tailwindCss = asset('css/tailwind.css');
        }
    @endphp
    @if($useCdn)
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            primary: {
                                50: '#f0f9ff',
                                100: '#e0f2fe',
                                200: '#bae6fd',
                                300: '#7dd3fc',
                                400: '#38bdf8',
                                500: '#0ea5e9',
                                600: '#0284c7',
                                700: '#0369a1',
                                800: '#075985',
                                900: '#0c4a6e',
                            },
                            secondary: {
                                50: '#f9fafb',
                                100: '#f3f4f6',
                                200: '#e5e7eb',
                                300: '#d1d5db',
                                400: '#9ca3af',
                                500: '#6b7280',
                                600: '#4b5563',
                                700: '#374151',
                                800: '#1f2937',
                                900: '#111827',
                            },
                            accent: {
                                50: '#f0fdf4',
                                100: '#dcfce7',
                                200: '#bbf7d0',
                                300: '#86efac',
                                400: '#4ade80',
                                500: '#22c55e',
                                600: '#16a34a',
                                700: '#15803d',
                                800: '#166534',
                                900: '#14532d',
                            },
                        },
                    },
                },
            }
        </script>
    @else
        <link rel="stylesheet" href="{{ $tailwindCss }}" media="print" onload="this.media='all'">
        <noscript><link rel="stylesheet" href="{{ $tailwindCss }}"></noscript>
    @endif
    
    <!-- Alpine.js for interactive components (deferred for performance) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    
    <!-- Essential CSS only - Optimized loading -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/line-awesome.min.css') }}" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/frontend/css/line-awesome.min.css') }}"></noscript>
    
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/slick.css') }}" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/frontend/css/slick.css') }}"></noscript>
    
    <!-- Dynamic styles -->
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/dynamic-style.css') }}">
    
    @if( get_user_lang_direction() === 'rtl')
        <link rel="stylesheet" href="{{ asset('assets/common/css/rtl.css') }}">
    @endif
    
    <!-- Canonical URL -->
    <link rel="canonical" href="{{canonical_url()}}" />
    
    <!-- Enhanced SEO Component -->
    @include('frontend.partials.seo-enhanced')
    
    <!-- Fallback Meta Tags for compatibility -->
    @if(request()->routeIs('homepage'))
        {!! render_site_meta() !!}
    @elseif( request()->routeIs('frontend.dynamic.page') && isset($page_type) && $page_type === 'page' && isset($page_post) )
        {!! render_site_title(optional($page_post)->title ) !!}
        {!! render_site_meta() !!}
    @else
        @yield('page-meta-data')
    @endif
    
    @include('frontend.partials.root-style')
    @yield('style')
    
    @if(!empty( get_static_option('site_third_party_tracking_code')))
        {!! get_static_option('site_third_party_tracking_code') !!}
    @endif
    
    @if(!empty(get_static_option('site_google_analytics')))
        {!! get_static_option('site_google_analytics') !!}
    @endif
</head>
<body class="__qixer bg-gray-50">
    @include('frontend.partials.preloader-modern')
    
    {{-- ใช้ navbar-modern เสมอ เพื่อให้ทุกหน้าใช้ Tailwind และแสดงผลถูกต้อง (ไม่พึ่งธีมเก่า 01/02) --}}
    @include('frontend.partials.pages-portion.navbars.navbar-modern')

