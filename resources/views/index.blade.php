@extends('layouts.app')

@section('content')
    <div class="space-y-8 max-w-4xl mx-auto">
        <div class="text-center space-y-4">
            <h1 class="text-4xl font-bold font-display bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                {{ $title ?? 'Page Title' }}
            </h1>
            <div class="h-1 w-20 bg-blue-600 mx-auto rounded-full"></div>
        </div>

        <div class="bg-slate-800/30 border border-slate-700/50 rounded-3xl p-12 space-y-6">
            <p class="text-slate-300 text-lg leading-relaxed">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
            </p>
            <p class="text-slate-300 text-lg leading-relaxed">
                Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
            </p>
            
            <div class="mt-8 pt-8 border-t border-slate-700/50">
                <button class="text-blue-400 hover:text-blue-300 transition-colors flex items-center">
                    Learn more about this project
                    <svg class="ml-2 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
@endsection
