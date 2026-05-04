<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Perpustakaan Digital</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    {{-- Tailwind CSS v3 CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    {{-- Alpine.js CDN --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        /* Subtle dot pattern overlay */
        .bg-pattern {
            background-image: radial-gradient(rgba(99, 102, 241, 0.08) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* Glassmorphism card */
        .glass-card {
            background: rgba(30, 41, 59, 0.60);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(148, 163, 184, 0.12);
        }

        /* Input focus ring animation */
        .input-glow:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25), 0 0 20px rgba(99, 102, 241, 0.08);
        }

        /* Floating orbs */
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-20px) scale(1.05); }
        }
        @keyframes float-slow {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-30px) scale(1.02); }
        }
        .orb-1 { animation: float 8s ease-in-out infinite; }
        .orb-2 { animation: float-slow 12s ease-in-out infinite 2s; }
        .orb-3 { animation: float 10s ease-in-out infinite 4s; }

        /* Fade-up entrance */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
    </style>
</head>
<body class="font-sans antialiased min-h-screen flex items-center justify-center p-4 sm:p-6 relative overflow-hidden"
      style="background: #0f172a;">

    {{-- Background gradient layers --}}
    <div class="fixed inset-0 bg-gradient-to-br from-[#0f172a] via-[#1e1b4b] to-[#0f172a]"></div>
    <div class="fixed inset-0 bg-pattern"></div>

    {{-- Floating decorative orbs --}}
    <div class="fixed top-[-10%] left-[-5%] w-[500px] h-[500px] rounded-full bg-indigo-600/10 blur-3xl orb-1 pointer-events-none"></div>
    <div class="fixed bottom-[-15%] right-[-10%] w-[600px] h-[600px] rounded-full bg-purple-600/10 blur-3xl orb-2 pointer-events-none"></div>
    <div class="fixed top-[40%] right-[20%] w-[300px] h-[300px] rounded-full bg-blue-600/5 blur-3xl orb-3 pointer-events-none"></div>

    {{-- Main card --}}
    <div class="relative z-10 w-full max-w-lg animate-fade-up"
         x-data="{ showPassword: false, showConfirm: false }">

        {{-- Branding --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg shadow-indigo-500/25 mb-5">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Perpustakaan Digital</h1>
            <p class="text-slate-400 text-sm mt-1.5">Sistem Manajemen Perpustakaan</p>
        </div>

        {{-- Glass card --}}
        <div class="glass-card rounded-2xl p-7 sm:p-8 shadow-2xl shadow-black/20">

            <div class="mb-6">
                <h2 class="text-xl font-bold text-white">Buat Akun Baru</h2>
                <p class="text-slate-400 text-sm mt-1">Isi formulir berikut untuk membuat akun Anda</p>
            </div>

            {{-- Flash messages --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-cloak
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="flex items-center gap-3 p-3.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20 mb-5">
                    <svg class="w-5 h-5 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-emerald-300 text-sm font-medium">{{ session('success') }}</span>
                    <button @click="show = false" class="ml-auto text-emerald-400/60 hover:text-emerald-400 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-cloak
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="flex items-center gap-3 p-3.5 rounded-xl bg-red-500/10 border border-red-500/20 mb-5">
                    <svg class="w-5 h-5 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-red-300 text-sm font-medium">{{ session('error') }}</span>
                    <button @click="show = false" class="ml-auto text-red-400/60 hover:text-red-400 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if(session('warning'))
                <div x-data="{ show: true }" x-show="show" x-cloak
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="flex items-center gap-3 p-3.5 rounded-xl bg-amber-500/10 border border-amber-500/20 mb-5">
                    <svg class="w-5 h-5 text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                    <span class="text-amber-300 text-sm font-medium">{{ session('warning') }}</span>
                    <button @click="show = false" class="ml-auto text-amber-400/60 hover:text-amber-400 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Section: Personal info --}}
                <div class="flex items-center gap-3 mb-5">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Informasi Pribadi</span>
                    <div class="flex-1 h-px bg-slate-700/40"></div>
                </div>

                <div class="space-y-4">
                    {{-- Name & Phone row --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Name --}}
                        <div>
                            <label for="name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Nama Lengkap</label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Nama lengkap Anda"
                                   class="input-glow w-full h-11 px-4 rounded-xl bg-slate-800/60 border border-slate-600/40 text-white placeholder-slate-500 text-sm font-medium outline-none transition-all duration-200 focus:border-indigo-500/60 focus:bg-slate-800/80 hover:border-slate-500/50 {{ $errors->has('name') ? 'border-red-500/60 bg-red-500/5' : '' }}">
                            @error('name')
                                <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label for="no_telepon" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">No. Telepon</label>
                            <input type="text"
                                   id="no_telepon"
                                   name="no_telepon"
                                   value="{{ old('no_telepon') }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="input-glow w-full h-11 px-4 rounded-xl bg-slate-800/60 border border-slate-600/40 text-white placeholder-slate-500 text-sm font-medium outline-none transition-all duration-200 focus:border-indigo-500/60 focus:bg-slate-800/80 hover:border-slate-500/50 {{ $errors->has('no_telepon') ? 'border-red-500/60 bg-red-500/5' : '' }}">
                            @error('no_telepon')
                                <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="contoh@email.com"
                               class="input-glow w-full h-11 px-4 rounded-xl bg-slate-800/60 border border-slate-600/40 text-white placeholder-slate-500 text-sm font-medium outline-none transition-all duration-200 focus:border-indigo-500/60 focus:bg-slate-800/80 hover:border-slate-500/50 {{ $errors->has('email') ? 'border-red-500/60 bg-red-500/5' : '' }}">
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div>
                        <label for="alamat" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Alamat</label>
                        <textarea id="alamat"
                                  name="alamat"
                                  rows="3"
                                  placeholder="Alamat lengkap Anda"
                                  class="input-glow w-full px-4 py-3 rounded-xl bg-slate-800/60 border border-slate-600/40 text-white placeholder-slate-500 text-sm font-medium outline-none transition-all duration-200 focus:border-indigo-500/60 focus:bg-slate-800/80 hover:border-slate-500/50 resize-none {{ $errors->has('alamat') ? 'border-red-500/60 bg-red-500/5' : '' }}">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Section: Account security --}}
                <div class="flex items-center gap-3 mt-7 mb-5">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-slate-500">Keamanan Akun</span>
                    <div class="flex-1 h-px bg-slate-700/40"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Password</label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'"
                                   id="password"
                                   name="password"
                                   placeholder="Minimal 6 karakter"
                                   class="input-glow w-full h-11 px-4 pr-11 rounded-xl bg-slate-800/60 border border-slate-600/40 text-white placeholder-slate-500 text-sm font-medium outline-none transition-all duration-200 focus:border-indigo-500/60 focus:bg-slate-800/80 hover:border-slate-500/50 {{ $errors->has('password') ? 'border-red-500/60 bg-red-500/5' : '' }}">
                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 transition-colors">
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm password --}}
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Konfirmasi Password</label>
                        <div class="relative">
                            <input :type="showConfirm ? 'text' : 'password'"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Ulangi password"
                                   class="input-glow w-full h-11 px-4 pr-11 rounded-xl bg-slate-800/60 border border-slate-600/40 text-white placeholder-slate-500 text-sm font-medium outline-none transition-all duration-200 focus:border-indigo-500/60 focus:bg-slate-800/80 hover:border-slate-500/50 {{ $errors->has('password_confirmation') ? 'border-red-500/60 bg-red-500/5' : '' }}">
                            <button type="button"
                                    @click="showConfirm = !showConfirm"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 transition-colors">
                                <svg x-show="!showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showConfirm" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="mt-1.5 text-xs text-red-400 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full h-12 mt-7 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white font-semibold text-sm shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 active:scale-[0.98] transition-all duration-200 cursor-pointer">
                    Buat Akun Sekarang
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-3 my-6">
                <div class="flex-1 h-px bg-slate-700/60"></div>
                <span class="text-xs text-slate-500 font-medium">atau</span>
                <div class="flex-1 h-px bg-slate-700/60"></div>
            </div>

            {{-- Login link --}}
            <p class="text-center text-sm text-slate-400">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-indigo-400 font-semibold hover:text-indigo-300 transition-colors">Masuk di sini</a>
            </p>
        </div>

        {{-- Footer --}}
        <p class="text-center text-xs text-slate-600 mt-6">&copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.</p>
    </div>

</body>
</html>
