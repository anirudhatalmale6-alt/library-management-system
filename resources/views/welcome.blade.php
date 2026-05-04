<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>

    {{-- Tailwind CSS v3 CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                },
            },
        }
    </script>

    {{-- Alpine.js with Intersect plugin --}}
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        html { scroll-behavior: smooth; }

        /* Glassmorphism base */
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glass-strong {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #60a5fa 0%, #a78bfa 50%, #f472b6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Floating animation for decorative elements */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(3deg); }
        }

        @keyframes float-delayed {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(-2deg); }
        }

        @keyframes float-slow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .float-1 { animation: float 6s ease-in-out infinite; }
        .float-2 { animation: float-delayed 7s ease-in-out infinite 1s; }
        .float-3 { animation: float-slow 8s ease-in-out infinite 2s; }

        /* Glow pulse for hero CTA */
        @keyframes glow-pulse {
            0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); }
            50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.6); }
        }

        .glow-btn:hover {
            animation: glow-pulse 2s ease-in-out infinite;
        }

        /* Fade-in animation classes for Alpine x-intersect */
        .fade-up-init {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.7s ease-out, transform 0.7s ease-out;
        }

        .fade-up-active {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-left-init {
            opacity: 0;
            transform: translateX(-30px);
            transition: opacity 0.7s ease-out, transform 0.7s ease-out;
        }

        .fade-left-active {
            opacity: 1;
            transform: translateX(0);
        }

        .fade-right-init {
            opacity: 0;
            transform: translateX(30px);
            transition: opacity 0.7s ease-out, transform 0.7s ease-out;
        }

        .fade-right-active {
            opacity: 1;
            transform: translateX(0);
        }

        /* Decorative book shape */
        .book-shape {
            width: 120px;
            height: 160px;
            border-radius: 4px 12px 12px 4px;
            position: relative;
        }

        .book-shape::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 8px;
            border-radius: 4px 0 0 4px;
            background: rgba(255, 255, 255, 0.15);
        }

        /* Subtle grid pattern overlay */
        .grid-pattern {
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
        }
    </style>
</head>

<body class="bg-[#0f172a] text-white font-sans antialiased overflow-x-hidden">

    {{-- ===== NAVBAR ===== --}}
    <nav class="fixed top-0 left-0 right-0 z-50 glass"
         x-data="{ scrolled: false }"
         x-on:scroll.window="scrolled = (window.scrollY > 20)"
         :class="scrolled ? 'shadow-lg shadow-black/20' : ''">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                {{-- Logo --}}
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-blue-500 to-violet-600 flex items-center justify-center shadow-lg shadow-blue-500/25 group-hover:shadow-blue-500/40 transition-shadow duration-300">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-lg sm:text-xl font-bold tracking-tight">
                        Perpustakaan <span class="gradient-text">Digital</span>
                    </span>
                </a>

                {{-- Login Button --}}
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 hover:border-white/20 text-sm font-semibold transition-all duration-300 hover:scale-105">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    Login
                </a>
            </div>
        </div>
    </nav>

    {{-- ===== HERO SECTION ===== --}}
    <section class="relative min-h-screen flex items-center pt-20 grid-pattern">
        {{-- Background gradient orbs --}}
        <div class="absolute top-1/4 -left-32 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 -right-32 w-96 h-96 bg-violet-600/20 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-indigo-600/10 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-8 items-center">

                {{-- Left: Text Content --}}
                <div x-data="{ shown: false }"
                     x-intersect.once="shown = true"
                     class="fade-up-init"
                     :class="shown ? 'fade-up-active' : ''">

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass text-sm text-blue-300 font-medium mb-6">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Sistem Perpustakaan Modern
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                        Temukan Buku<br>
                        Terbaik Untuk<br>
                        <span class="gradient-text">Masa Depanmu</span>
                    </h1>

                    <p class="text-lg sm:text-xl text-slate-400 leading-relaxed mb-10 max-w-lg">
                        Jelajahi koleksi buku digital lengkap dengan sistem manajemen perpustakaan modern.
                        Pinjam, baca, dan kelola semua dari satu platform.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('login') }}"
                           class="glow-btn inline-flex items-center justify-center gap-2 px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-violet-600 hover:from-blue-500 hover:to-violet-500 text-white font-bold text-lg transition-all duration-300 hover:scale-105 shadow-xl shadow-blue-600/25">
                            Mulai Jelajahi
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Right: Decorative Book Imagery --}}
                <div class="relative h-[400px] sm:h-[480px] lg:h-[520px] hidden md:flex items-center justify-center"
                     x-data="{ shown: false }"
                     x-intersect.once="shown = true">

                    {{-- Book 1 --}}
                    <div class="absolute float-1"
                         :class="shown ? 'fade-right-active' : ''"
                         style="top: 10%; left: 10%; transition-delay: 0.2s;"
                         class="fade-right-init">
                        <div class="book-shape bg-gradient-to-br from-blue-500 to-blue-700 shadow-2xl shadow-blue-500/30 flex flex-col items-center justify-center p-4">
                            <svg class="w-10 h-10 text-white/80 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
                            </svg>
                            <div class="text-white/90 text-xs font-semibold text-center">Sains &<br>Teknologi</div>
                        </div>
                    </div>

                    {{-- Book 2 (center, larger) --}}
                    <div class="absolute float-2"
                         :class="shown ? 'fade-up-active' : ''"
                         style="top: 15%; left: 35%; transition-delay: 0.4s;"
                         class="fade-up-init">
                        <div class="book-shape bg-gradient-to-br from-violet-500 to-purple-700 shadow-2xl shadow-violet-500/30 flex flex-col items-center justify-center p-4"
                             style="width: 140px; height: 190px;">
                            <svg class="w-12 h-12 text-white/80 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                            <div class="text-white/90 text-xs font-semibold text-center">Sastra &<br>Budaya</div>
                        </div>
                    </div>

                    {{-- Book 3 --}}
                    <div class="absolute float-3"
                         :class="shown ? 'fade-left-active' : ''"
                         style="top: 8%; right: 8%; transition-delay: 0.6s;"
                         class="fade-left-init">
                        <div class="book-shape bg-gradient-to-br from-emerald-500 to-teal-700 shadow-2xl shadow-emerald-500/30 flex flex-col items-center justify-center p-4">
                            <svg class="w-10 h-10 text-white/80 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                            </svg>
                            <div class="text-white/90 text-xs font-semibold text-center">Pendidikan</div>
                        </div>
                    </div>

                    {{-- Book 4 --}}
                    <div class="absolute float-1"
                         :class="shown ? 'fade-up-active' : ''"
                         style="bottom: 12%; left: 15%; transition-delay: 0.8s;"
                         class="fade-up-init">
                        <div class="book-shape bg-gradient-to-br from-amber-500 to-orange-700 shadow-2xl shadow-amber-500/30 flex flex-col items-center justify-center p-4"
                             style="width: 110px; height: 148px;">
                            <svg class="w-9 h-9 text-white/80 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605" />
                            </svg>
                            <div class="text-white/90 text-xs font-semibold text-center">Bisnis</div>
                        </div>
                    </div>

                    {{-- Book 5 --}}
                    <div class="absolute float-2"
                         :class="shown ? 'fade-right-active' : ''"
                         style="bottom: 8%; right: 12%; transition-delay: 1s;"
                         class="fade-right-init">
                        <div class="book-shape bg-gradient-to-br from-rose-500 to-pink-700 shadow-2xl shadow-rose-500/30 flex flex-col items-center justify-center p-4"
                             style="width: 115px; height: 155px;">
                            <svg class="w-10 h-10 text-white/80 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42" />
                            </svg>
                            <div class="text-white/90 text-xs font-semibold text-center">Seni &<br>Desain</div>
                        </div>
                    </div>

                    {{-- Decorative rings --}}
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 rounded-full border border-white/5"></div>
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 rounded-full border border-white/[0.03]"></div>
                </div>
            </div>
        </div>

        {{-- Scroll indicator --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-slate-500 text-sm">
            <span>Scroll</span>
            <div class="w-5 h-8 rounded-full border-2 border-slate-600 flex justify-center pt-1.5">
                <div class="w-1 h-2 rounded-full bg-slate-500 animate-bounce"></div>
            </div>
        </div>
    </section>

    {{-- ===== FEATURES SECTION ===== --}}
    <section class="relative py-24 sm:py-32">
        <div class="absolute inset-0 bg-gradient-to-b from-[#0f172a] via-slate-900 to-[#0f172a]"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Section Header --}}
            <div class="text-center mb-16 sm:mb-20"
                 x-data="{ shown: false }"
                 x-intersect.once="shown = true"
                 :class="shown ? 'fade-up-active' : ''"
                 class="fade-up-init">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold mb-4">
                    Kenapa Memilih <span class="gradient-text">Kami?</span>
                </h2>
                <p class="text-slate-400 text-lg max-w-2xl mx-auto">
                    Platform perpustakaan digital yang dirancang untuk kemudahan dan kenyamanan Anda
                </p>
            </div>

            {{-- Feature Cards --}}
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">

                {{-- Feature 1: Koleksi Lengkap --}}
                <div x-data="{ shown: false, hovered: false }"
                     x-intersect.once="shown = true"
                     @mouseenter="hovered = true"
                     @mouseleave="hovered = false"
                     :class="shown ? 'fade-up-active' : ''"
                     class="fade-up-init group"
                     style="transition-delay: 0.1s;">
                    <div class="glass-strong rounded-3xl p-8 sm:p-10 h-full transition-all duration-500 hover:bg-white/[0.12] hover:scale-[1.03] hover:shadow-2xl hover:shadow-blue-500/10">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center mb-6 shadow-lg shadow-blue-500/25 group-hover:shadow-blue-500/40 transition-shadow duration-300">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-white">Koleksi Lengkap</h3>
                        <p class="text-slate-400 leading-relaxed">
                            Ribuan judul buku dari berbagai kategori dan genre. Temukan referensi akademik,
                            novel, hingga buku pengembangan diri dalam satu tempat.
                        </p>
                    </div>
                </div>

                {{-- Feature 2: Sistem Modern --}}
                <div x-data="{ shown: false }"
                     x-intersect.once="shown = true"
                     :class="shown ? 'fade-up-active' : ''"
                     class="fade-up-init group"
                     style="transition-delay: 0.25s;">
                    <div class="glass-strong rounded-3xl p-8 sm:p-10 h-full transition-all duration-500 hover:bg-white/[0.12] hover:scale-[1.03] hover:shadow-2xl hover:shadow-violet-500/10">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-violet-500 to-purple-700 flex items-center justify-center mb-6 shadow-lg shadow-violet-500/25 group-hover:shadow-violet-500/40 transition-shadow duration-300">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-white">Sistem Modern</h3>
                        <p class="text-slate-400 leading-relaxed">
                            Manajemen peminjaman otomatis, pencarian cerdas, dan notifikasi
                            real-time. Semua proses perpustakaan menjadi lebih efisien.
                        </p>
                    </div>
                </div>

                {{-- Feature 3: Akses Mudah --}}
                <div x-data="{ shown: false }"
                     x-intersect.once="shown = true"
                     :class="shown ? 'fade-up-active' : ''"
                     class="fade-up-init group sm:col-span-2 lg:col-span-1"
                     style="transition-delay: 0.4s;">
                    <div class="glass-strong rounded-3xl p-8 sm:p-10 h-full transition-all duration-500 hover:bg-white/[0.12] hover:scale-[1.03] hover:shadow-2xl hover:shadow-emerald-500/10">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center mb-6 shadow-lg shadow-emerald-500/25 group-hover:shadow-emerald-500/40 transition-shadow duration-300">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-white">Akses Mudah</h3>
                        <p class="text-slate-400 leading-relaxed">
                            Akses perpustakaan kapan saja, dari mana saja. Tampilan responsif yang nyaman
                            di desktop maupun perangkat mobile Anda.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== STATS SECTION ===== --}}
    <section class="relative py-24 sm:py-32">
        <div class="absolute inset-0 bg-gradient-to-b from-[#0f172a] via-blue-950/40 to-[#0f172a]"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Section Header --}}
            <div class="text-center mb-16 sm:mb-20"
                 x-data="{ shown: false }"
                 x-intersect.once="shown = true"
                 :class="shown ? 'fade-up-active' : ''"
                 class="fade-up-init">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold mb-4">
                    Dipercaya oleh <span class="gradient-text">Banyak Pengguna</span>
                </h2>
                <p class="text-slate-400 text-lg max-w-2xl mx-auto">
                    Angka yang membuktikan komitmen kami dalam menyediakan layanan perpustakaan terbaik
                </p>
            </div>

            {{-- Stats Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-8">

                {{-- Stat 1: Buku --}}
                <div x-data="{ shown: false, count: 0, target: 1000 }"
                     x-intersect.once="shown = true; let start = 0; const step = () => { start += 25; count = Math.min(start, target); if (start < target) requestAnimationFrame(step); }; step();"
                     :class="shown ? 'fade-up-active' : ''"
                     class="fade-up-init"
                     style="transition-delay: 0.1s;">
                    <div class="glass-strong rounded-3xl p-8 sm:p-10 text-center transition-all duration-500 hover:bg-white/[0.12] hover:scale-[1.03]">
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-blue-500/20 to-blue-600/20 border border-blue-500/20 flex items-center justify-center mb-5">
                            <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <div class="text-4xl sm:text-5xl font-extrabold text-white mb-2">
                            <span x-text="count.toLocaleString('id-ID')">0</span><span class="text-blue-400">+</span>
                        </div>
                        <div class="text-slate-400 font-medium text-lg">Koleksi Buku</div>
                    </div>
                </div>

                {{-- Stat 2: Anggota --}}
                <div x-data="{ shown: false, count: 0, target: 500 }"
                     x-intersect.once="shown = true; let start = 0; const step = () => { start += 12; count = Math.min(start, target); if (start < target) requestAnimationFrame(step); }; step();"
                     :class="shown ? 'fade-up-active' : ''"
                     class="fade-up-init"
                     style="transition-delay: 0.25s;">
                    <div class="glass-strong rounded-3xl p-8 sm:p-10 text-center transition-all duration-500 hover:bg-white/[0.12] hover:scale-[1.03]">
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-violet-500/20 to-purple-600/20 border border-violet-500/20 flex items-center justify-center mb-5">
                            <svg class="w-8 h-8 text-violet-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                        </div>
                        <div class="text-4xl sm:text-5xl font-extrabold text-white mb-2">
                            <span x-text="count.toLocaleString('id-ID')">0</span><span class="text-violet-400">+</span>
                        </div>
                        <div class="text-slate-400 font-medium text-lg">Anggota Aktif</div>
                    </div>
                </div>

                {{-- Stat 3: Akses 24/7 --}}
                <div x-data="{ shown: false, count: 0, target: 24 }"
                     x-intersect.once="shown = true; let start = 0; const step = () => { start += 1; count = Math.min(start, target); if (start < target) requestAnimationFrame(step); }; step();"
                     :class="shown ? 'fade-up-active' : ''"
                     class="fade-up-init"
                     style="transition-delay: 0.4s;">
                    <div class="glass-strong rounded-3xl p-8 sm:p-10 text-center transition-all duration-500 hover:bg-white/[0.12] hover:scale-[1.03]">
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-emerald-500/20 to-teal-600/20 border border-emerald-500/20 flex items-center justify-center mb-5">
                            <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="text-4xl sm:text-5xl font-extrabold text-white mb-2">
                            <span x-text="count">0</span><span class="text-emerald-400">/7</span>
                        </div>
                        <div class="text-slate-400 font-medium text-lg">Akses Online</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== CTA SECTION ===== --}}
    <section class="relative py-24 sm:py-32">
        <div class="absolute inset-0 bg-gradient-to-b from-[#0f172a] to-slate-900"></div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center"
             x-data="{ shown: false }"
             x-intersect.once="shown = true"
             :class="shown ? 'fade-up-active' : ''"
             class="fade-up-init">
            <div class="glass-strong rounded-3xl p-10 sm:p-16 relative overflow-hidden">
                {{-- Decorative gradient blobs inside CTA --}}
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-blue-600/20 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-violet-600/20 rounded-full blur-3xl"></div>

                <div class="relative">
                    <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">
                        Siap Mulai Membaca?
                    </h2>
                    <p class="text-slate-400 text-lg mb-8 max-w-xl mx-auto">
                        Bergabunglah sekarang dan nikmati akses penuh ke seluruh koleksi perpustakaan digital kami.
                    </p>
                    <a href="{{ route('login') }}"
                       class="glow-btn inline-flex items-center gap-2 px-10 py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-violet-600 hover:from-blue-500 hover:to-violet-500 text-white font-bold text-lg transition-all duration-300 hover:scale-105 shadow-xl shadow-blue-600/25">
                        Masuk Sekarang
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== FOOTER ===== --}}
    <footer class="relative border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                {{-- Logo --}}
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-violet-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-slate-400">Perpustakaan Digital</span>
                </div>

                {{-- Copyright --}}
                <p class="text-sm text-slate-500">
                    &copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

</body>

</html>
