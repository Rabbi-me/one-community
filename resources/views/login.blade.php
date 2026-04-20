@extends('layouts.app')

@section('content')
@php
    $loginType = request('type', 'user');
@endphp

<div class="min-h-[70vh] flex flex-col items-center justify-center">
    <div class="w-full max-w-md text-center mb-8">
         <h1 class="text-4xl font-extrabold font-display bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
            {{ $loginType === 'admin' ? 'Admin Portal' : 'User Entry' }}
        </h1>
        <p class="text-slate-400 mt-2">
            {{ $loginType === 'admin' ? 'Secure access for administrators only' : 'Join our community with your details' }}
        </p>
    </div>

    <div class="w-full max-w-md relative">
        <!-- Decoration -->
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-blue-500 rounded-full blur-[100px] opacity-20"></div>
        <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-purple-500 rounded-full blur-[100px] opacity-20"></div>

        <div class="relative bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-3xl p-8 shadow-2xl">
            @if ($errors->any())
            <div class="mb-6 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="/login" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="login_type" value="{{ $loginType }}">
                
                @if($loginType !== 'admin')
                <!-- Name field only for regular users -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Username</label>
                    <input type="text" name="name" placeholder="Enter your name" required
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
                    <input type="email" name="email" placeholder="name@example.com" required
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                </div>

                @if($loginType === 'admin')
                <!-- Password field only for admin -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                    <input type="password" name="password" placeholder="••••••••" required
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center text-slate-400 cursor-pointer">
                        <input type="checkbox" class="mr-2 rounded border-slate-700 bg-slate-800 text-blue-600 focus:ring-blue-500/50 focus:ring-offset-slate-900">
                        Remember me
                    </label>
                    <a href="#" class="text-blue-400 hover:text-blue-300 transition-colors">Forgot password?</a>
                </div>
                @endif

                <button type="submit" 
                    class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-lg shadow-blue-500/25 active:scale-[0.98] mt-4">
                    {{ $loginType === 'admin' ? 'Access Admin Panel' : 'Submit Details' }}
                </button>
            </form>

            @if($loginType !== 'admin')
            <div class="mt-8 text-center text-sm text-slate-400 italic">
                By submitting, you agree to our terms of service.
            </div>
            @endif
        </div>
    </div>
</div>
@endsection