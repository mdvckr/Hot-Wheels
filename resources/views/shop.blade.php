@extends('layouts.app')

@section('title', 'Shop - Hot Wheels Collector Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-4">
        <ol class="flex items-center space-x-2 font-pixel text-[7px]">
            <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-hw-yellow transition">Home</a></li>
            <li class="text-gray-700">▶</li>
            <li class="text-hw-yellow">Shop</li>
        </ol>
    </nav>

    <h1 class="font-pixel text-white text-lg mb-6">SHOP</h1>

    <div class="flex flex-col lg:flex-row gap-6">
        <!-- ===== SIDEBAR ===== -->
        <aside class="w-full lg:w-64 flex-shrink-0">
            <div class="pixel-card p-5 space-y-6 sticky top-24">
                <!-- Search -->
                <div>
                    <h3 class="font-pixel text-white text-[8px] mb-3 flex items-center gap-2">
                        <span class="text-hw-red">■</span> SEARCH
                    </h3>
                    <div class="flex">
                        <input type="text" placeholder="Search..." class="pixel-input flex-1 w-full">
                        <button class="bg-hw-red text-white px-3 border-l-0 border-3 border-hw-gray hover:bg-hw-darkred transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Price Range -->
                <div>
                    <h3 class="font-pixel text-white text-[8px] mb-3 flex items-center gap-2">
                        <span class="text-hw-red">■</span> PRICE
                    </h3>
                    <input type="range" min="0" max="5000000" value="5000000" class="w-full mb-2" id="priceRange">
                    <div class="flex justify-between font-pixel text-[6px] text-gray-500">
                        <span>Rp 0</span>
                        <span class="text-hw-yellow" id="priceValue">Rp 5.000.000</span>
                    </div>
                </div>

                <!-- Category -->
                <div>
                    <h3 class="font-pixel text-white text-[8px] mb-3 flex items-center gap-2">
                        <span class="text-hw-red">■</span> CATEGORY
                    </h3>
                    <ul class="space-y-2">
                        @php
                            $cats = [
                                ['name' => 'HW Mainline', 'count' => 120],
                                ['name' => 'Premium', 'count' => 56],
                                ['name' => 'Monster Trucks', 'count' => 32],
                                ['name' => 'Vintage', 'count' => 25],
                                ['name' => 'Mystery Box', 'count' => 12],
                            ];
                        @endphp
                        @foreach($cats as $cat)
                        <li>
                            <label class="flex items-center justify-between cursor-pointer group">
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" class="pixel-checkbox">
                                    <span class="text-xs text-gray-400 group-hover:text-hw-yellow transition">{{ $cat['name'] }}</span>
                                </div>
                                <span class="font-pixel text-[6px] text-gray-600">({{ $cat['count'] }})</span>
                            </label>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Brand -->
                <div>
                    <h3 class="font-pixel text-white text-[8px] mb-3 flex items-center gap-2">
                        <span class="text-hw-red">■</span> BRAND
                    </h3>
                    <ul class="space-y-2">
                        @php
                            $brands = [
                                ['name' => 'Hot Wheels', 'count' => 210],
                                ['name' => 'Matchbox', 'count' => 78],
                                ['name' => 'Tomica', 'count' => 15],
                            ];
                        @endphp
                        @foreach($brands as $brand)
                        <li>
                            <label class="flex items-center justify-between cursor-pointer group">
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" class="pixel-checkbox">
                                    <span class="text-xs text-gray-400 group-hover:text-hw-yellow transition">{{ $brand['name'] }}</span>
                                </div>
                                <span class="font-pixel text-[6px] text-gray-600">({{ $brand['count'] }})</span>
                            </label>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Availability -->
                <div>
                    <h3 class="font-pixel text-white text-[8px] mb-3 flex items-center gap-2">
                        <span class="text-hw-red">■</span> AVAILABILITY
                    </h3>
                    <ul class="space-y-2">
                        <li>
                            <label class="flex items-center justify-between cursor-pointer group">
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" checked class="pixel-checkbox">
                                    <span class="text-xs text-gray-400 group-hover:text-hw-yellow transition">In Stock</span>
                                </div>
                                <span class="font-pixel text-[6px] text-gray-600">(190)</span>
                            </label>
                        </li>
                        <li>
                            <label class="flex items-center justify-between cursor-pointer group">
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" class="pixel-checkbox">
                                    <span class="text-xs text-gray-400 group-hover:text-hw-yellow transition">Out of Stock</span>
                                </div>
                                <span class="font-pixel text-[6px] text-gray-600">(45)</span>
                            </label>
                        </li>
                    </ul>
                </div>

                <!-- Apply Filter -->
                <button class="pixel-btn pixel-btn-red w-full py-3 text-[8px]">
                    APPLY FILTER
                </button>
            </div>
        </aside>

        <!-- ===== PRODUCTS ===== -->
        <div class="flex-1">
            <!-- Top Bar -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3">
                <p class="font-pixel text-gray-500 text-[7px]">
                    Showing <span class="text-hw-yellow">1-12</span> of <span class="text-hw-yellow">210</span> products
                </p>
                <div class="flex items-center gap-2">
                    <span class="font-pixel text-gray-500 text-[7px]">Sort:</span>
                    <select class="pixel-select">
                        <option>Popular</option>
                        <option>Newest</option>
                        <option>Price ▲</option>
                        <option>Price ▼</option>
                        <option>Name A-Z</option>
                    </select>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @php
                    $shopProducts = [
                        ['name' => 'NISSAN SKYLINE GT-R (R34)', 'slug' => 'nissan-skyline-gtr-r34', 'price' => 79000],
                        ['name' => "'71 PORSCHE 911", 'slug' => '71-porsche-911', 'price' => 65000],
                        ['name' => 'HONDA CIVIC EG', 'slug' => 'honda-civic-eg', 'price' => 59000],
                        ['name' => 'LBWK NISSAN SILVIA (S15)', 'slug' => 'lbwk-nissan-silvia-s15', 'price' => 89000],
                        ['name' => "CUSTOM '69 VOLKSWAGEN", 'slug' => 'custom-69-volkswagen', 'price' => 75000],
                        ['name' => "'20 TOYOTA GR SUPRA", 'slug' => '20-toyota-gr-supra', 'price' => 60000],
                        ['name' => 'MCLAREN P1', 'slug' => 'mclaren-p1', 'price' => 99000],
                        ['name' => 'FORD GT', 'slug' => 'ford-gt', 'price' => 85000],
                        ['name' => 'MAZDA RX-7', 'slug' => 'mazda-rx7', 'price' => 65000],
                    ];
                @endphp

                @foreach($shopProducts as $product)
                <div class="pixel-card overflow-hidden group">
                    <div class="relative">
                        <button class="absolute top-2 right-2 w-7 h-7 bg-hw-darkblue/80 pixel-border flex items-center justify-center text-gray-400 hover:text-hw-red transition z-10 text-xs">♡</button>
                        <a href="{{ route('product.detail', $product['slug']) }}" class="block p-4 bg-hw-gray/30">
                            <img src="/images/products/{{ $product['slug'] }}.png" alt="{{ $product['name'] }}" class="w-full h-28 object-contain group-hover:scale-110 transition-transform duration-300" onerror="this.src='https://via.placeholder.com/300x200/1a1a2e/666666?text={{ urlencode($product['name']) }}'">
                        </a>
                    </div>
                    <div class="p-3">
                        <a href="{{ route('product.detail', $product['slug']) }}">
                            <h3 class="font-pixel text-gray-300 text-[6px] mb-2 leading-relaxed hover:text-hw-yellow transition truncate">{{ $product['name'] }}</h3>
                        </a>
                        <div class="flex items-center justify-between">
                            <span class="font-pixel text-hw-red text-[7px]">Rp {{ number_format($product['price'], 0, ',', '.') }}</span>
                            <button class="w-7 h-7 bg-hw-red pixel-border flex items-center justify-center hover:bg-hw-darkred transition">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex items-center justify-center mt-10 gap-1">
                <a href="#" class="font-pixel text-[7px] text-gray-600 hover:text-hw-yellow px-2 py-1 transition">◀ PREV</a>
                <a href="#" class="w-8 h-8 pixel-border bg-hw-red text-white font-pixel text-[7px] flex items-center justify-center">1</a>
                <a href="#" class="w-8 h-8 pixel-border bg-hw-gray text-gray-400 font-pixel text-[7px] flex items-center justify-center hover:bg-hw-red hover:text-white transition">2</a>
                <a href="#" class="w-8 h-8 pixel-border bg-hw-gray text-gray-400 font-pixel text-[7px] flex items-center justify-center hover:bg-hw-red hover:text-white transition">3</a>
                <a href="#" class="w-8 h-8 pixel-border bg-hw-gray text-gray-400 font-pixel text-[7px] flex items-center justify-center hover:bg-hw-red hover:text-white transition">4</a>
                <a href="#" class="w-8 h-8 pixel-border bg-hw-gray text-gray-400 font-pixel text-[7px] flex items-center justify-center hover:bg-hw-red hover:text-white transition">5</a>
                <span class="font-pixel text-gray-600 text-[7px] px-1">...</span>
                <a href="#" class="w-8 h-8 pixel-border bg-hw-gray text-gray-400 font-pixel text-[7px] flex items-center justify-center hover:bg-hw-red hover:text-white transition">10</a>
                <a href="#" class="font-pixel text-[7px] text-gray-600 hover:text-hw-yellow px-2 py-1 transition">NEXT ▶</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const priceRange = document.getElementById('priceRange');
    const priceValue = document.getElementById('priceValue');
    if (priceRange && priceValue) {
        priceRange.addEventListener('input', function() {
            priceValue.textContent = 'Rp ' + parseInt(this.value).toLocaleString('id-ID');
        });
    }
</script>
@endpush
@endsection
