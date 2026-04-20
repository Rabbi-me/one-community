@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-10 pb-20">
    <!-- Header -->
    <div class="text-center">
        <h1 class="text-4xl font-extrabold font-display bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
            Registered Users List
        </h1>
        <p class="text-slate-400 mt-2">Managing system access and member profiles</p>
    </div>
    
    @if(session('success'))
    <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl text-center text-sm animate-pulse">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 px-4 py-3 rounded-xl text-center text-sm animate-pulse">
        {{ session('error') }}
    </div>
    @endif

    <!-- Users Vertical Column (Line by Line) -->
    <div class="flex flex-col space-y-4">
        @forelse($users as $user)
        <div class="group relative bg-slate-800/20 backdrop-blur-xl border border-slate-700/50 rounded-2xl p-4 transition-all hover:bg-slate-700/30 hover:border-blue-500/30 flex items-center justify-between">
            <!-- User Primary Info (Line start) -->
            <div class="flex items-center space-x-6">
                <!-- Avatar Circle -->
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-600/20 to-purple-600/20 border border-blue-500/30 flex items-center justify-center text-blue-400 font-bold shadow-inner">
                    {{ substr($user->name, 0, 1) }}
                </div>
                
                <!-- Details -->
                <div class="flex flex-col">
                    <span class="text-lg font-bold text-white group-hover:text-blue-400 transition-colors">{{ $user->name }}</span>
                    <span class="text-sm text-slate-500 font-medium tracking-tight">{{ $user->email }}</span>
                </div>
            </div>

            <!-- Meta info (Line end) -->
            <div class="flex items-center space-x-8 text-right">
                <div class="hidden sm:flex flex-col">
                    <span class="text-[10px] font-bold text-slate-600 uppercase tracking-widest">Joined On</span>
                    <span class="text-sm text-slate-400 font-medium">{{ $user->created_at->format('d M, Y') }}</span>
                </div>
                
                
                <!-- Delete Action -->
                @if($user->email !== 'admin@gmail.com')
                <form action="{{ route('users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-10 h-10 rounded-lg bg-slate-900/50 flex items-center justify-center text-slate-600 hover:bg-rose-500/10 hover:text-rose-400 transition-all border border-slate-700/50 hover:border-rose-500/30" title="Delete User">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </form>
                @else
                <div class="w-10 h-10 rounded-lg bg-slate-900/50 flex items-center justify-center text-blue-400/50 border border-blue-500/20" title="System Admin">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-slate-900/40 rounded-3xl p-20 text-center border border-dashed border-slate-700">
             <p class="text-slate-500">No members found in the database.</p>
        </div>
        @endforelse
    </div>

    <!-- Navigation Footer -->
    <div class="flex justify-center border-t border-slate-800/50 pt-10">
        <a href="/user-login" class="px-6 py-2 bg-slate-800/50 hover:bg-slate-700/50 border border-slate-700/50 rounded-xl text-sm font-semibold text-slate-400 hover:text-white transition-all flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Add New User Entry
        </a>
    </div>
</div>
@endsection
