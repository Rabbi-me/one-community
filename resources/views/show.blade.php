@extends('layouts.app')

@section('content')
<div class="min-h-[60vh] flex flex-col items-center justify-center">
    <div class="w-full max-w-md">
        <!-- Glow Effect -->
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-blue-500 rounded-full blur-[100px] opacity-20"></div>

        <div class="relative bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-3xl p-10 shadow-2xl text-center">
            <!-- Success Icon / User Image -->
            @if(isset($image) && $image)
                <div class="w-32 h-32 rounded-3xl overflow-hidden border-4 border-green-500/30 shadow-2xl mx-auto mb-6 scale-110 bg-slate-900">
                    <img src="{{ asset($image) }}" alt="{{ $name }}" class="w-full h-full object-contain">
                </div>
            @else
                <div class="w-20 h-20 bg-green-500/10 border border-green-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            @endif

            <h1 class="text-3xl font-extrabold font-display bg-gradient-to-r from-green-400 to-blue-400 bg-clip-text text-transparent mb-2">
                {{ $message ?? 'user login Successful' }}
            </h1>
            <p class="text-slate-400 mb-8 lowercase tracking-wide">Your authentication was successful</p>

            <!-- User Info -->
            <div class="space-y-4 text-left bg-slate-900/50 p-6 rounded-2xl border border-slate-700/50">
                <div>
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] block mb-1">User Name</label>
                    <p class="text-white font-medium">{{ $name }}</p>
                </div>
                <div class="pt-4 border-t border-slate-700/30">
                    <label class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] block mb-1">Email Address</label>
                    <p class="text-white font-medium">{{ $email }}</p>
                </div>
            </div>

            <div class="mt-10">
                <a href="/home" class="inline-flex items-center text-sm font-semibold text-blue-400 hover:text-blue-300 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Go to Home Page
                </a>
            </div>
        </div>
    </div>
</div>
@endsection