@props(['product', 'isNew' => false])

<div class="bg-white rounded-xl card-shadow overflow-hidden group transition-all duration-300 hover:-translate-y-1">
    <div class="relative">
        <!-- New Badge -->
        @if($isNew)
        <span class="absolute top-3 left-3 bg-red-600 text-white text-xs font-semibold px-2 py-1 rounded z-10">
            NEW
        </span>
        @endif
        
        <!-- Wishlist Button -->
        <button class="absolute top-3 right-3 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-red-50 transition z-10">
            <svg class="w-4 h-4 text-gray-400 hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
        </button>
        
        <!-- Product Image -->
        <a href="{{ route('product.detail', $product['slug'] ?? 'product') }}" class="block p-4 bg-gray-50">
            <img 
                src="{{ $product['image'] ?? '/images/placeholder.png' }}" 
                alt="{{ $product['name'] }}" 
                class="w-full h-40 object-contain group-hover:scale-105 transition-transform duration-300"
            >
        </a>
    </div>
    
    <div class="p-4">
        <!-- Product Name -->
        <a href="{{ route('product.detail', $product['slug'] ?? 'product') }}" class="block">
            <h3 class="font-semibold text-gray-900 text-sm mb-2 line-clamp-2 hover:text-red-600 transition">
                {{ $product['name'] }}
            </h3>
        </a>
        
        <!-- Price and Cart -->
        <div class="flex items-center justify-between">
            <span class="text-red-600 font-bold">
                Rp {{ number_format($product['price'], 0, ',', '.') }}
            </span>
            <button class="w-9 h-9 bg-red-600 rounded-lg flex items-center justify-center hover:bg-red-700 transition">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </button>
        </div>
    </div>
</div>
