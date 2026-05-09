@extends('layouts.app')

@section('title', ($product['name'] ?? 'Product') . ' - Hot Wheels Collector Store')

@php
    if (!isset($product)) {
        $product = [
            'name' => 'NISSAN SKYLINE GT-R (R34)',
            'slug' => 'nissan-skyline-gtr-r34',
            'price' => 79000,
            'stock' => 'In Stock',
            'description' => 'The legend returns! Nissan Skyline GT-R (R34) in stunning detail. A must-have for every collector.',
            'images' => [
                '/images/products/skyline.png',
                '/images/products/skyline-2.png',
                '/images/products/skyline-3.png',
                '/images/products/skyline-4.png',
            ],
        ];
    }
@endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-6">
        <ol class="flex items-center space-x-2 font-pixel text-[7px]">
            <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-hw-yellow transition">Home</a></li>
            <li class="text-gray-700">▶</li>
            <li><a href="{{ route('shop') }}" class="text-gray-600 hover:text-hw-yellow transition">Shop</a></li>
            <li class="text-gray-700">▶</li>
            <li class="text-hw-yellow">{{ $product['name'] }}</li>
        </ol>
    </nav>

    <div class="grid lg:grid-cols-2 gap-8 lg:gap-10">
        <!-- Product Images -->
        <div class="space-y-4">
            <!-- Main Image -->
            <div class="pixel-card p-8 relative">
                <span class="absolute top-3 left-3 bg-hw-red text-white font-pixel text-[6px] px-2.5 py-1.5 pixel-badge z-10">NEW</span>
                <img
                    src="{{ $product['images'][0] }}"
                    alt="{{ $product['name'] }}"
                    class="w-full h-64 sm:h-72 object-contain"
                    id="mainImage"
                    onerror="this.src='https://via.placeholder.com/500x400/1a1a2e/666666?text={{ urlencode($product['name']) }}'"
                >
            </div>

            <!-- Thumbnails -->
            <div class="grid grid-cols-4 gap-3">
                @foreach($product['images'] as $index => $image)
                <button
                    class="bg-hw-gray p-2 transition thumbnail-btn {{ $index === 0 ? 'pixel-border-yellow' : 'pixel-border' }}"
                    onclick="changeImage('{{ $image }}', this)"
                >
                    <img src="{{ $image }}" alt="View {{ $index + 1 }}" class="w-full h-14 object-contain" onerror="this.src='https://via.placeholder.com/120x80/2a2a3e/666666?text=View+{{ $index + 1 }}'">
                </button>
                @endforeach
            </div>
        </div>

        <!-- Product Info -->
        <div class="space-y-5">
            <div>
                <h1 class="font-pixel text-white text-sm sm:text-base mb-4 leading-relaxed">{{ $product['name'] }}</h1>
                <p class="font-pixel text-hw-red text-lg">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
            </div>

            <div class="flex items-center gap-2">
                <span class="font-pixel text-gray-500 text-[7px]">Stock:</span>
                <span class="font-pixel text-green-400 text-[7px]">{{ $product['stock'] }}</span>
            </div>

            <p class="text-gray-400 text-sm leading-relaxed">
                {{ $product['description'] }}
            </p>

            <!-- Quantity -->
            <div class="space-y-2">
                <span class="font-pixel text-gray-300 text-[8px]">Quantity</span>
                <div class="flex items-center gap-0">
                    <button class="w-10 h-10 bg-hw-gray pixel-border flex items-center justify-center text-gray-400 hover:text-white hover:bg-hw-red transition font-pixel text-sm" onclick="decreaseQty()">-</button>
                    <input type="number" id="quantity" value="1" min="1" class="w-14 h-10 bg-hw-darkblue text-white text-center border-y-4 border-black font-pixel text-[9px] focus:outline-none">
                    <button class="w-10 h-10 bg-hw-gray pixel-border flex items-center justify-center text-gray-400 hover:text-white hover:bg-hw-red transition font-pixel text-sm" onclick="increaseQty()">+</button>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-3 pt-2">
                <button class="pixel-btn pixel-btn-red flex-1 py-3.5 text-[9px]" id="add-to-cart-btn">
                    ADD TO CART
                </button>
                <button class="pixel-btn pixel-btn-yellow flex-1 py-3.5 text-[9px]" id="pay-button">
                    BUY NOW
                </button>
                <button class="w-12 h-12 bg-hw-gray pixel-border flex items-center justify-center text-gray-400 hover:text-hw-red hover:border-hw-red transition text-lg" onclick="this.classList.toggle('text-hw-red'); this.classList.toggle('border-hw-red');">
                    ♡
                </button>
            </div>

            <!-- Features -->
            <div class="border-t-2 border-hw-gray pt-5 space-y-3">
                <div class="flex items-center gap-3">
                    <span class="text-green-400 font-pixel text-[10px]">✓</span>
                    <span class="text-gray-400 text-xs">100% Original Product</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-green-400 font-pixel text-[10px]">✓</span>
                    <span class="text-gray-400 text-xs">Fast Shipping</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-green-400 font-pixel text-[10px]">✓</span>
                    <span class="text-gray-400 text-xs">Secure Payment</span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    function changeImage(src, btn) {
        document.getElementById('mainImage').src = src;
        document.querySelectorAll('.thumbnail-btn').forEach(b => {
            b.className = b.className.replace('pixel-border-yellow', 'pixel-border');
        });
        btn.className = btn.className.replace('pixel-border', 'pixel-border-yellow');
    }

    function increaseQty() {
        const input = document.getElementById('quantity');
        input.value = parseInt(input.value) + 1;
    }

    function decreaseQty() {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
    }

    const addToCartBtn = document.getElementById('add-to-cart-btn');
    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', function () {
            const qty = document.getElementById('quantity').value;
            
            fetch("{{ route('cart.add') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    id: "{{ $product['slug'] }}",
                    name: "{{ $product['name'] }}",
                    price: {{ $product['price'] }},
                    quantity: parseInt(qty),
                    image: "{{ $product['images'][0] }}"
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    const badge = document.getElementById('nav-cart-badge');
                    if(badge) {
                        badge.innerText = data.cart_count;
                        badge.classList.remove('hidden');
                    }
                    addToCartBtn.innerText = "ADDED!";
                    setTimeout(() => { addToCartBtn.innerText = "ADD TO CART"; }, 2000);
                }
            })
            .catch(error => alert("Error: " + error.message));
        });
    }

    const payButton = document.getElementById('pay-button');
    if (payButton) {
        payButton.addEventListener('click', function () {
            const qty = document.getElementById('quantity').value;
            const productName = "{{ $product['name'] }}";
            const price = {{ $product['price'] }};
            
            payButton.disabled = true;
            payButton.innerText = "PROCESSING...";

            fetch("{{ route('checkout.process') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_name: productName,
                    price: price,
                    quantity: qty
                })
            })
            .then(response => response.json())
            .then(data => {
                payButton.disabled = false;
                payButton.innerText = "BUY NOW";
                
                if (data.token) {
                    window.snap.pay(data.token, {
                        onSuccess: function(result){
                            alert("Payment success!"); console.log(result);
                        },
                        onPending: function(result){
                            alert("Waiting for payment!"); console.log(result);
                        },
                        onError: function(result){
                            alert("Payment failed!"); console.log(result);
                        },
                        onClose: function(){
                            alert('You closed the popup without finishing the payment');
                        }
                    });
                } else {
                    alert("Error getting token: " + (data.error || JSON.stringify(data)));
                }
            })
            .catch(error => {
                payButton.disabled = false;
                payButton.innerText = "BUY NOW";
                alert("Error: " + error.message);
            });
        });
    }
</script>
@endpush
@endsection
