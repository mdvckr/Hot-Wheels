@extends('layouts.app')

@section('title', 'Hot Wheels Collector Store - Build Your Speed Legend')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-hw-darkblue via-hw-blue to-gray-900 relative overflow-hidden scanline">
    <div class="checkered-bg absolute inset-0 opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20 relative z-10">
        <div class="grid lg:grid-cols-2 gap-8 items-center">
            <div class="slide-in">
                <h1 class="font-pixel text-white text-xl sm:text-2xl lg:text-3xl mb-6 leading-loose">
                    BUILD YOUR<br>
                    <span class="text-hw-yellow">SPEED LEGEND</span>
                </h1>
                <p class="text-gray-400 mb-8 text-sm leading-relaxed">
                    Discover premium Hot Wheels<br>collections and rare diecast cars!
                </p>
                <a href="{{ route('shop') }}" class="pixel-btn pixel-btn-red px-6 py-3 text-[9px] inline-flex items-center gap-2">
                    SHOP NOW
                    <span class="blink">▶</span>
                </a>
            </div>
            <div class="relative flex justify-center float">
                <div class="bg-hw-gray pixel-border p-6 w-full max-w-sm">
                    <img src="/images/hero-car.png" alt="Hot Wheels Car" class="w-full h-48 object-contain" onerror="this.parentElement.innerHTML='<div class=\'text-center py-8\'><div class=\'text-6xl mb-4\'>🏎️</div><p class=\'font-pixel text-gray-500 text-[8px]\'>HERO CAR</p></div>'">
                </div>
                <img src="/images/hotwheels-logo.png" alt="Hot Wheels" class="absolute -top-2 -right-2 w-24" onerror="this.style.display='none'">
            </div>
        </div>
    </div>
    <!-- Dot indicators -->
    <div class="flex justify-center gap-3 pb-6 relative z-10">
        <span class="w-3 h-3 bg-hw-red pixel-border"></span>
        <span class="w-3 h-3 bg-hw-gray pixel-border"></span>
        <span class="w-3 h-3 bg-hw-gray pixel-border"></span>
        <span class="w-3 h-3 bg-hw-gray pixel-border"></span>
    </div>
</section>

<!-- Features Section -->
<section class="py-8 bg-hw-blue border-y-4 border-hw-gray">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @php
                $features = [
                    ['icon' => '🚚', 'title' => 'FAST SHIPPING', 'desc' => 'Pengiriman cepat ke seluruh Indonesia'],
                    ['icon' => '✅', 'title' => '100% ORIGINAL', 'desc' => 'Produk original dan terjamin'],
                    ['icon' => '⭐', 'title' => 'LIMITED EDITION', 'desc' => 'Koleksi langka dan terbatas'],
                    ['icon' => '🛡️', 'title' => 'SECURE PAYMENT', 'desc' => 'Pembayaran aman dan terpercaya'],
                ];
            @endphp

            @foreach($features as $feature)
            <div class="pixel-card p-4 text-center group hover:border-hw-yellow">
                <div class="w-14 h-14 bg-hw-gray pixel-border mx-auto mb-3 flex items-center justify-center text-2xl group-hover:bg-hw-red transition">
                    {{ $feature['icon'] }}
                </div>
                <h3 class="font-pixel text-white text-[7px] mb-2 leading-relaxed">{{ $feature['title'] }}</h3>
                <p class="text-gray-500 text-[10px] leading-relaxed">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Shop by Category -->
<section class="py-12 bg-hw-darkblue">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="font-pixel text-white text-[11px] flex items-center gap-2">
                SHOP BY CATEGORY
                <span class="text-hw-red blink">✕</span>
            </h2>
            <a href="{{ route('categories') }}" class="font-pixel text-gray-500 hover:text-hw-yellow text-[7px] transition">
                View All ▶
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 lg:gap-5">
            @php
                $categories = [
                    ['name' => 'HW MAINLINE', 'slug' => 'hw-mainline', 'image' => '/images/categories/mainline.png', 'emoji' => '🚗'],
                    ['name' => 'PREMIUM', 'slug' => 'premium', 'image' => '/images/categories/premium.png', 'emoji' => '🏎️'],
                    ['name' => 'MONSTER TRUCKS', 'slug' => 'monster-trucks', 'image' => '/images/categories/monster.png', 'emoji' => '🚙'],
                    ['name' => 'VINTAGE', 'slug' => 'vintage', 'image' => '/images/categories/vintage.png', 'emoji' => '🏁'],
                    ['name' => 'MYSTERY BOX', 'slug' => 'mystery-box', 'image' => '/images/categories/mystery.png', 'emoji' => '❓'],
                ];
            @endphp

            @foreach($categories as $category)
            <a href="{{ route('shop', ['category' => $category['slug']]) }}" class="block group text-center">
                <div class="pixel-card p-5 transition-all duration-200">
                    <div class="w-20 h-20 mx-auto bg-hw-gray pixel-border flex items-center justify-center mb-3 overflow-hidden group-hover:border-hw-yellow">
                        <img src="{{ $category['image'] }}" alt="{{ $category['name'] }}" class="w-14 h-14 object-contain" onerror="this.parentElement.innerHTML='<span class=\'text-3xl\'>{{ $category['emoji'] }}</span>'">
                    </div>
                    <h3 class="font-pixel text-gray-400 text-[7px] group-hover:text-hw-yellow transition leading-relaxed">{{ $category['name'] }}</h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- New Arrival -->
<section class="py-12 bg-hw-blue">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="font-pixel text-white text-[11px] flex items-center gap-2">
                NEW ARRIVAL
                <span class="text-hw-yellow">⭐</span>
            </h2>
            <a href="{{ route('new-arrival') }}" class="font-pixel text-gray-500 hover:text-hw-yellow text-[7px] transition">
                View All ▶
            </a>
        </div>

        <div class="relative">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 lg:gap-5">
                @php
                    $newProducts = [
                        ['name' => 'NISSAN SKYLINE GT-R (R34)', 'slug' => 'nissan-skyline-gtr-r34', 'price' => 79000, 'image' => '/images/products/skyline.png'],
                        ['name' => "'71 PORSCHE 911", 'slug' => '71-porsche-911', 'price' => 65000, 'image' => '/images/products/porsche.png'],
                        ['name' => 'HONDA CIVIC EG', 'slug' => 'honda-civic-eg', 'price' => 59000, 'image' => '/images/products/civic.png'],
                        ['name' => 'LBWK NISSAN SILVIA (S15)', 'slug' => 'lbwk-nissan-silvia-s15', 'price' => 89000, 'image' => '/images/products/silvia.png'],
                    ];
                @endphp

                @foreach($newProducts as $product)
                <div class="pixel-card overflow-hidden group">
                    <div class="relative">
                        <span class="absolute top-2 left-2 bg-hw-red text-white font-pixel text-[6px] px-2 py-1 pixel-badge z-10">NEW</span>
                        <button class="absolute top-2 right-2 w-7 h-7 bg-hw-darkblue/80 pixel-border flex items-center justify-center text-gray-400 hover:text-hw-red transition z-10 text-xs">♡</button>
                        <a href="{{ route('product.detail', $product['slug']) }}" class="block p-5 bg-hw-gray/50">
                            <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-32 object-contain group-hover:scale-110 transition-transform duration-300" onerror="this.src='https://via.placeholder.com/300x200/1a1a2e/666666?text={{ urlencode($product['name']) }}'">
                        </a>
                    </div>
                    <div class="p-4">
                        <a href="{{ route('product.detail', $product['slug']) }}">
                            <h3 class="font-pixel text-gray-300 text-[7px] mb-3 leading-relaxed hover:text-hw-yellow transition truncate">{{ $product['name'] }}</h3>
                        </a>
                        <div class="flex items-center justify-between">
                            <span class="font-pixel text-hw-red text-[8px]">Rp {{ number_format($product['price'], 0, ',', '.') }}</span>
                            <button class="w-8 h-8 bg-hw-red pixel-border flex items-center justify-center hover:bg-hw-darkred transition">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Slider Arrows -->
            <button class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-3 w-10 h-10 bg-hw-gray pixel-border items-center justify-center hover:bg-hw-red text-gray-400 hover:text-white transition hidden lg:flex">
                <span class="font-pixel text-sm">◀</span>
            </button>
            <button class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-3 w-10 h-10 bg-hw-gray pixel-border items-center justify-center hover:bg-hw-red text-gray-400 hover:text-white transition hidden lg:flex">
                <span class="font-pixel text-sm">▶</span>
            </button>
        </div>
    </div>
</section>

<!-- Promo Banner -->
<section class="py-8 bg-hw-darkblue">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-hw-red checkered-bg pixel-border-yellow overflow-hidden relative">
            <div class="flex flex-col sm:flex-row items-center justify-between p-8 sm:p-10 relative z-10">
                <div class="text-white text-center sm:text-left mb-6 sm:mb-0">
                    <p class="font-pixel text-[9px] mb-3 text-yellow-200">LIMITED TIME OFFER!</p>
                    <p class="font-pixel text-xl sm:text-2xl leading-relaxed">
                        UP TO <span class="text-hw-yellow">30%</span> OFF
                    </p>
                </div>
                <a href="{{ route('shop') }}" class="pixel-btn pixel-btn-white px-6 py-3 text-[9px] inline-flex items-center gap-2">
                    SHOP NOW
                    <span class="blink">▶</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection