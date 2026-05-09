@extends('layouts.app')

@section('title', 'About Us - Hot Wheels Collector Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <nav class="mb-6">
        <ol class="flex items-center space-x-2 font-pixel text-[7px]">
            <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-hw-yellow transition">Home</a></li>
            <li class="text-gray-700">▶</li>
            <li class="text-hw-yellow">About Us</li>
        </ol>
    </nav>

    <h1 class="font-pixel text-white text-lg mb-6">ABOUT US</h1>

    <div class="pixel-card p-8">
        <p class="text-gray-400 leading-relaxed mb-4">
            Welcome to <span class="text-hw-yellow font-bold">Hot Wheels Collector Store</span> — your ultimate destination for premium Hot Wheels diecast cars and collectibles.
        </p>
        <p class="text-gray-400 leading-relaxed mb-4">
            We are passionate collectors dedicated to bringing you the finest selection of Hot Wheels models, from classic mainline releases to rare premium editions.
        </p>
        <p class="text-gray-400 leading-relaxed">
            Every product in our store is <span class="text-green-400">100% original</span> and carefully inspected to ensure the highest quality for your collection.
        </p>
        <div class="mt-6 pt-4 border-t-2 border-hw-gray">
            <p class="font-pixel text-hw-red text-[8px]">START YOUR COLLECTION TODAY! <span class="blink">▶</span></p>
        </div>
    </div>
</div>
@endsection
