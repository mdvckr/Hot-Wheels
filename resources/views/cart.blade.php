@extends('layouts.app')

@section('title', 'Your Cart - Hot Wheels Collector Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-6">
        <ol class="flex items-center space-x-2 font-pixel text-[7px]">
            <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-hw-yellow transition">Home</a></li>
            <li class="text-gray-700">▶</li>
            <li class="text-hw-yellow">Shopping Cart</li>
        </ol>
    </nav>

    <h1 class="font-pixel text-white text-lg mb-6">SHOPPING CART</h1>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Cart Items -->
        <div class="lg:w-2/3 space-y-4">
            @if(count($cart) > 0)
                @foreach($cart as $id => $details)
                <div class="pixel-card p-4 flex flex-col sm:flex-row gap-4 items-center" id="cart-item-{{ $id }}">
                    <div class="w-full sm:w-32 h-32 bg-hw-darkblue pixel-border flex items-center justify-center p-2">
                        <img src="{{ $details['image'] }}" alt="{{ $details['name'] }}" class="w-full h-full object-contain" onerror="this.src='https://via.placeholder.com/150/1a1a2e/666666?text=Image'">
                    </div>
                    <div class="flex-1 space-y-2 text-center sm:text-left w-full">
                        <h3 class="font-pixel text-white text-[10px] leading-relaxed">{{ $details['name'] }}</h3>
                        <p class="font-pixel text-hw-red text-xs">Rp {{ number_format($details['price'], 0, ',', '.') }}</p>
                        <div class="flex items-center justify-center sm:justify-start gap-0 mt-3">
                            <button class="w-8 h-8 bg-hw-gray pixel-border flex items-center justify-center text-gray-400 hover:text-white hover:bg-hw-red transition font-pixel text-xs" onclick="updateCart('{{ $id }}', -1)">-</button>
                            <input type="number" id="qty-{{ $id }}" value="{{ $details['quantity'] }}" min="1" class="w-12 h-8 bg-hw-darkblue text-white text-center border-y-4 border-black font-pixel text-[8px] focus:outline-none" readonly>
                            <button class="w-8 h-8 bg-hw-gray pixel-border flex items-center justify-center text-gray-400 hover:text-white hover:bg-hw-red transition font-pixel text-xs" onclick="updateCart('{{ $id }}', 1)">+</button>
                        </div>
                    </div>
                    <div class="w-full sm:w-auto flex justify-center mt-2 sm:mt-0">
                        <button class="w-10 h-10 bg-hw-gray pixel-border flex items-center justify-center text-gray-400 hover:text-hw-red hover:border-hw-red transition" title="Remove Item" onclick="removeFromCart('{{ $id }}')">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </div>
                </div>
                @endforeach
            @else
                <div class="pixel-card p-8 text-center">
                    <p class="text-gray-400 mb-4">Your cart is currently empty.</p>
                    <a href="{{ route('shop') }}" class="pixel-btn pixel-btn-yellow inline-block py-3 px-6 text-[9px]">START SHOPPING</a>
                </div>
            @endif
        </div>

        <!-- Order Summary -->
        <div class="lg:w-1/3">
            <div class="pixel-card p-6 sticky top-24">
                <h2 class="font-pixel text-white text-[11px] mb-5 pb-3 border-b-2 border-hw-gray">ORDER SUMMARY</h2>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between text-gray-400 text-sm">
                        @php $totalQty = array_sum(array_column($cart, 'quantity')); @endphp
                        <span>Subtotal (<span id="summary-count">{{ $totalQty }}</span> items)</span>
                        <span class="font-pixel text-[9px] text-white" id="summary-subtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-400 text-sm">
                        <span>Shipping</span>
                        <span class="font-pixel text-[9px] text-white">Rp {{ count($cart) > 0 ? number_format($shipping, 0, ',', '.') : '0' }}</span>
                    </div>
                    <div class="pt-4 border-t-2 border-hw-gray flex justify-between items-end">
                        <span class="font-pixel text-[10px] text-white">TOTAL</span>
                        <span class="font-pixel text-hw-yellow text-sm" id="summary-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if(count($cart) > 0)
                <button class="pixel-btn pixel-btn-red w-full py-4 text-[9px] mb-3" id="checkout-btn">
                    PROCEED TO CHECKOUT
                </button>
                @endif
                <a href="{{ route('shop') }}" class="block text-center text-gray-500 hover:text-hw-yellow font-pixel text-[7px] transition mt-4">
                    ◀ CONTINUE SHOPPING
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
@if(count($cart) > 0)
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    function updateCart(id, change) {
        const input = document.getElementById('qty-' + id);
        let currentQty = parseInt(input.value);
        let newQty = currentQty + change;
        
        if (newQty < 1) return;
        
        input.value = newQty;
        
        fetch("{{ route('cart.update') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ id: id, quantity: newQty })
        }).then(() => window.location.reload());
    }

    function removeFromCart(id) {
        if(!confirm('Remove this item from cart?')) return;
        
        fetch("{{ route('cart.remove') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ id: id })
        }).then(() => window.location.reload());
    }

    const checkoutBtn = document.getElementById('checkout-btn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function () {
            checkoutBtn.disabled = true;
            checkoutBtn.innerText = "PROCESSING...";

            fetch("{{ route('checkout.process') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    cart_checkout: true // Flag to tell controller to use session data
                })
            })
            .then(response => response.json())
            .then(data => {
                checkoutBtn.disabled = false;
                checkoutBtn.innerText = "PROCEED TO CHECKOUT";
                
                if (data.token) {
                    window.snap.pay(data.token, {
                        onSuccess: function(result){
                            alert("Payment success!"); window.location.reload();
                        },
                        onPending: function(result){
                            alert("Waiting for payment!"); window.location.reload();
                        },
                        onError: function(result){
                            alert("Payment failed!"); window.location.reload();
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
                checkoutBtn.disabled = false;
                checkoutBtn.innerText = "PROCEED TO CHECKOUT";
                alert("Error: " + error.message);
            });
        });
    }
</script>
@endif
@endpush
@endsection
