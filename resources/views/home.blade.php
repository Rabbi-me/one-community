@extends('layouts.app')

@section('content')
    <div class="space-y-16 pb-20">
        <!-- Hero Section -->
        <div class="text-center space-y-6 relative py-10">
            <!-- Background Glow -->
            <div class="absolute inset-0 flex items-center justify-center -z-10">
                <div class="w-96 h-96 bg-blue-600/10 rounded-full blur-[120px]"></div>
            </div>

            <h1 class="text-5xl font-extrabold tracking-tight sm:text-7xl font-display">
                Discover Our <span class="bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-600 bg-clip-text text-transparent">Creative Community</span>
            </h1>
            <p class="text-slate-400 text-xl max-w-2xl mx-auto leading-relaxed">
                Celebrating our newest members. A premium workspace where innovation meets elegance.
            </p>
            
            <div class="flex justify-center gap-4 pt-4">
                <a href="/user-login" class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-2xl font-bold transition-all shadow-xl shadow-blue-500/25 active:scale-95">
                    Join the Club
                </a>
            </div>
        </div>

        <!-- Registered User Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse ($users as $user)
                <div class="group relative">
                    <!-- Glow Background Effect (Hover) -->
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-purple-600 rounded-[2.5rem] opacity-0 group-hover:opacity-30 blur-xl transition duration-500"></div>
                    
                    <div class="relative bg-slate-900/60 backdrop-blur-2xl border border-slate-800/80 rounded-[2.5rem] p-5 h-full flex flex-col transition-all duration-500 group-hover:border-blue-500/50 group-hover:-translate-y-2">
                        
                        <!-- Top Badges Row -->
                        <div class="flex justify-between items-center mb-5">
                            <!-- Hours Ago Badge -->
                            <div class="bg-blue-500/10 border border-blue-500/20 px-3 py-1 rounded-full">
                                <span class="text-[10px] font-black uppercase text-blue-400 tracking-tighter">
                                    {{ floor($user->created_at->diffInHours(now())) }} Hours Ago
                                </span>
                            </div>

                            @if($loop->first)
                                <span class="bg-amber-500/10 border border-amber-500/20 text-amber-500 text-[10px] font-black uppercase px-3 py-1 rounded-full">Newest</span>
                            @endif
                        </div>

                        <!-- User Image (Central & Framed) -->
                        <div class="relative group-hover:scale-[1.02] transition-transform duration-500 px-2 pb-6">
                            <div class="aspect-[4/3] w-full rounded-[2rem] overflow-hidden border-2 border-slate-800 group-hover:border-blue-500/50 shadow-2xl bg-slate-950">
                                @if($user->image)
                                    <img src="{{ asset($user->image) }}" alt="{{ $user->name }}" class="w-full h-full object-contain transition-transform duration-1000 group-hover:scale-110">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center">
                                        <span class="text-6xl font-black text-slate-700/30 group-hover:text-blue-500/20 transition-colors uppercase">{{ substr($user->name, 0, 1) }}</span>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Premium Status Pip -->
                            <div class="absolute bottom-4 right-1 bg-slate-950 p-1.5 rounded-full border border-slate-800">
                                <div class="w-2.5 h-2.5 rounded-full bg-blue-500 shadow-[0_0_12px_rgba(59,130,246,0.8)]"></div>
                            </div>
                        </div>

                        <!-- User Info -->
                        <div class="flex-grow text-center space-y-2">
                            <h3 class="text-2xl font-black text-white group-hover:bg-gradient-to-r group-hover:from-blue-400 group-hover:to-purple-400 group-hover:bg-clip-text group-hover:text-transparent transition-all duration-300">
                                {{ $user->name }}
                            </h3>
                            <p class="text-slate-500 text-sm font-medium">{{ $user->email }}</p>
                        </div>

                        <!-- Divider & Footer -->
                        <div class="mt-6 pt-5 border-t border-slate-800/60 flex items-center justify-between">
                            <div class="flex flex-col items-start px-2">
                                <span class="text-[9px] font-bold text-slate-600 uppercase tracking-widest leading-none mb-1">Status</span>
                                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-tight">Active Member</span>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-600 group-hover:text-blue-400 group-hover:border-blue-500/40 transition-all">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="col-span-full py-32 text-center bg-slate-900/30 rounded-[3rem] border-2 border-dashed border-slate-800 backdrop-blur-sm">
                    <div class="w-20 h-20 bg-slate-800/50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-600">
                         <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 01-12 0v1z" />
                        </svg>
                    </div>
                    <p class="text-slate-500 text-2xl font-display">Our community is waiting for its first star.</p>
                    <a href="/user-login" class="mt-6 inline-block text-blue-400 hover:text-blue-300 font-bold transition-colors">Start the journey &rarr;</a>
                </div>
            @endforelse
        </div>
    </div>
@endsection