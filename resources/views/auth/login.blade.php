@extends('layouts.app')

@section('title', 'Login - Hot Wheels Collector Store')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12 checkered-bg">
    <div class="max-w-md w-full space-y-8 pixel-card p-8 relative scanline overflow-hidden">
        <div class="text-center relative z-10">
            <div class="bg-hw-red text-white font-pixel text-xs px-3 py-2 pixel-border inline-block mb-4">HW</div>
            <h2 class="font-pixel text-white text-sm tracking-widest uppercase">ACCESS GRANTED?</h2>
            <p class="mt-2 font-pixel text-hw-yellow text-[8px] tracking-wider uppercase">Please enter your credentials</p>
        </div>

        <form class="mt-8 space-y-6 relative z-10" action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label for="email" class="font-pixel text-[8px] text-gray-400 block mb-2 uppercase">Email Address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required 
                        class="pixel-input w-full" placeholder="name@example.com" value="{{ old('email') }}">
                    @error('email')
                        <p class="text-hw-red font-pixel text-[6px] mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="font-pixel text-[8px] text-gray-400 block mb-2 uppercase">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required 
                        class="pixel-input w-full" placeholder="••••••••">
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember_me" name="remember" type="checkbox" class="pixel-checkbox">
                    <label for="remember_me" class="ml-2 block font-pixel text-[8px] text-gray-400 uppercase cursor-pointer">
                        Remember me
                    </label>
                </div>

                <div class="text-xs">
                    <a href="#" class="font-pixel text-[8px] text-hw-yellow hover:text-white transition uppercase">
                        Forgot?
                    </a>
                </div>
            </div>

            <div>
                <button type="submit" class="pixel-btn pixel-btn-red w-full py-4 text-[10px] tracking-widest">
                    INITIALIZE LOGIN
                </button>
            </div>
        </form>

        <div class="text-center mt-4 relative z-10">
            <p class="font-pixel text-[7px] text-gray-500 uppercase">
                New collector? 
                <a href="#" class="text-hw-yellow hover:text-white transition">Sign up here</a>
            </p>
        </div>
    </div>
</div>
@endsection
