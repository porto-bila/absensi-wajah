@extends('layouts.guest')

@section('title', 'Login - SmartFace Attendance')

@section('content')
<div class="login-card p-8 animate-fade-in-up">
    {{-- Logo --}}
    <div class="text-center mb-8">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-neon-pink to-fuchsia flex items-center justify-center animate-pulse-glow">
            <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-white">SmartFace</h1>
        <p class="text-gray-400 text-sm mt-1">Sistem Absensi Wajah Otomatis</p>
    </div>

    {{-- Login Form --}}
    <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="form-label">Email</label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </span>
                <input type="email" name="email" value="{{ old('email') }}" class="form-input pl-11" placeholder="admin@smartface.com" required autofocus id="login-email">
            </div>
            @error('email')
                <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="form-label">Password</label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </span>
                <input type="password" name="password" class="form-input pl-11" placeholder="••••••••" required id="login-password">
            </div>
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-600 bg-gray-800 text-neon-pink focus:ring-neon-pink/30">
                <span class="text-gray-400 text-sm">Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="btn-glow w-full text-center" id="login-submit">
            Masuk
        </button>
    </form>

    {{-- Demo Credentials --}}
    <div class="mt-6 p-4 rounded-xl bg-white/5 border border-white/5">
        <p class="text-gray-500 text-xs font-medium mb-2">Demo Login:</p>
        <div class="space-y-1 text-xs text-gray-400">
            <p><span class="text-neon-pink">Admin:</span> admin@smartface.com / password</p>
            <p><span class="text-fuchsia">Guru:</span> guru@smartface.com / password</p>
        </div>
    </div>
</div>
@endsection
