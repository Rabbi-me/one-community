@extends('layouts.app')

@section('content')
<div class="min-h-[70vh] flex flex-col items-center justify-center">
    <div class="w-full max-w-md text-center mb-8">
         <h1 class="text-4xl font-extrabold font-display bg-gradient-to-r from-blue-400 to-green-400 bg-clip-text text-transparent">
            User Registration
        </h1>
        <p class="text-slate-400 mt-2">
            Enter your details to register and login
        </p>
    </div>

    <div class="w-full max-w-md relative">
        <!-- Decoration -->
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-green-500 rounded-full blur-[100px] opacity-10"></div>
        <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-blue-500 rounded-full blur-[100px] opacity-10"></div>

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

            <form action="/login" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="login_type" value="user">
                
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">User Name</label>
                    <input type="text" name="name" id="nameInput" placeholder="Enter your full name" required
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-green-500/50 focus:border-green-500 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
                    <input type="email" name="email" id="emailInput" placeholder="you@example.com" required
                        class="w-full bg-slate-900/50 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-green-500/50 focus:border-green-500 transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Profile Picture</label>
                    <div class="relative group/file">
                        <input type="file" name="image" id="imageInput" required accept="image/*"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div id="imageDisplay" class="w-full bg-slate-900/50 border border-slate-700 border-dashed rounded-xl px-4 py-3 text-slate-500 group-hover/file:border-green-500/50 group-hover/file:bg-green-500/5 transition-all flex items-center justify-center space-x-2">
                            <svg id="imageIcon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span id="fileName" class="text-sm font-medium">Select an image...</span>
                        </div>
                    </div>
                </div>

                <button type="submit" 
                    class="w-full bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-500 hover:to-blue-500 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-lg shadow-green-500/25 active:scale-[0.98] mt-4">
                    Register and Login
                </button>
            </form>

            <script>
                // Function to update input style
                function updateInputStyle(input) {
                    if (input.value.trim() !== '') {
                        input.classList.remove('border-slate-700');
                        input.classList.add('border-green-500', 'bg-green-500/10');
                    } else {
                        input.classList.add('border-slate-700');
                        input.classList.remove('border-green-500', 'bg-green-500/10');
                    }
                }

                // Listeners for Name and Email
                const nameInput = document.getElementById('nameInput');
                const emailInput = document.getElementById('emailInput');

                nameInput.addEventListener('input', () => updateInputStyle(nameInput));
                emailInput.addEventListener('input', () => updateInputStyle(emailInput));

                // Listener for Image
                document.getElementById('imageInput').addEventListener('change', function(e) {
                    const display = document.getElementById('imageDisplay');
                    const text = document.getElementById('fileName');
                    const icon = document.getElementById('imageIcon');
                    
                    if (this.files && this.files.length > 0) {
                        const fileName = this.files[0].name;
                        display.classList.remove('border-slate-700', 'text-slate-500');
                        display.classList.add('border-green-500', 'bg-green-500/10', 'text-green-400');
                        text.textContent = 'Image Selected: ' + fileName;
                        icon.classList.add('text-green-500');
                    } else {
                        display.classList.add('border-slate-700', 'text-slate-500');
                        display.classList.remove('border-green-500', 'bg-green-500/10', 'text-green-400');
                        text.textContent = 'Select an image...';
                        icon.classList.remove('text-green-500');
                    }
                });
            </script>

            <div class="mt-8 text-center text-sm text-slate-400 italic">
                Get started today by joining our premium workspace.
            </div>
        </div>
    </div>
</div>
@endsection
