<!-- Pixel Navbar -->
<nav class="bg-hw-darkblue border-b-4 border-hw-red sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <div class="bg-hw-red text-white font-pixel text-xs px-2 py-1.5 pixel-border">HW</div>
                <div class="flex flex-col leading-none">
                    <span class="font-pixel text-white text-[10px] tracking-wider">HOTWHEELS</span>
                    <span class="font-pixel text-hw-yellow text-[6px] tracking-widest mt-1">COLLECTOR STORE</span>
                </div>
            </a>

            <!-- Nav Links (Desktop) -->
            <div class="hidden lg:flex items-center space-x-6">
                @php
                    $navLinks = [
                        ['route' => 'home', 'label' => 'HOME'],
                        ['route' => 'shop', 'label' => 'SHOP'],
                        ['route' => 'categories', 'label' => 'CATEGORIES'],
                        ['route' => 'new-arrival', 'label' => 'NEW ARRIVAL'],
                        ['route' => 'about', 'label' => 'ABOUT US'],
                    ];
                @endphp
                @foreach($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   class="font-pixel text-[8px] tracking-wide transition-all duration-200 py-1 relative
                          {{ request()->routeIs($link['route']) ? 'text-hw-yellow' : 'text-gray-400 hover:text-white' }}">
                    {{ $link['label'] }}
                    @if(request()->routeIs($link['route']))
                    <span class="absolute -bottom-1 left-0 right-0 h-0.5 bg-hw-yellow"></span>
                    @endif
                </a>
                @endforeach
            </div>

            <!-- Right Icons -->
            <div class="flex items-center space-x-3">
                <button class="text-gray-400 hover:text-hw-yellow transition p-1.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
                <button class="text-gray-400 hover:text-hw-red transition p-1.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>
                <button class="text-gray-400 hover:text-hw-yellow transition p-1.5 relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="absolute -top-1 -right-1 bg-hw-red text-white font-pixel text-[6px] w-4 h-4 flex items-center justify-center pixel-badge">3</span>
                </button>

                <!-- Mobile Menu -->
                <button class="lg:hidden text-gray-400 hover:text-white p-1.5" id="mobile-menu-btn">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="lg:hidden hidden border-t-2 border-hw-gray" id="mobile-menu">
        <div class="px-4 py-2 bg-hw-darkblue space-y-1">
            @foreach($navLinks as $link)
            <a href="{{ route($link['route']) }}"
               class="block py-2.5 px-3 font-pixel text-[8px] {{ request()->routeIs($link['route']) ? 'text-hw-yellow bg-hw-gray' : 'text-gray-400 hover:text-white hover:bg-hw-gray' }}">
                {{ $link['label'] }}
            </a>
            @endforeach
        </div>
    </div>
</nav>


