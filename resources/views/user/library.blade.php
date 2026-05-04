@extends('layouts.app')

@section('title', 'Library')
@section('sidebar-brand', 'Anggota')

@section('sidebar-nav')
    <a href="{{ route('user.home') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"/></svg>
        </span>
        <span>Home</span>
    </a>
    <a href="{{ route('user.library') }}" class="nav-link active">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </span>
        <span>Library</span>
    </a>
    <a href="{{ route('user.riwayat') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
        <span>Riwayat</span>
    </a>
    <a href="{{ route('user.denda') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
        <span>Denda</span>
    </a>
    <a href="{{ route('user.profile') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </span>
        <span>Profile</span>
    </a>
@endsection

@section('content')
    {{-- Search --}}
    <form method="GET" class="mb-4">
        <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </span>
            <input type="text" name="search" class="form-input pl-10" placeholder="Cari buku..." value="{{ request('search') }}">
        </div>
    </form>

    {{-- Category Filters --}}
    <div class="flex gap-2 overflow-x-auto pb-3 mb-6 scrollbar-thin">
        <a href="{{ url()->current() }}"
           class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 border
                  {{ !request('kategori') ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-indigo-400 hover:-translate-y-0.5' }}">
            Semua
        </a>
        @foreach($kategoris as $k)
        <a href="{{ url()->current() }}?kategori={{ $k->id }}&search={{ request('search') }}"
           class="flex-shrink-0 px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 border
                  {{ request('kategori') == $k->id ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-indigo-400 hover:-translate-y-0.5' }}">
            {{ $k->nama }}
        </a>
        @endforeach
    </div>

    {{-- Book Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4 mb-6">
        @forelse($books as $book)
        <a href="{{ route('user.buku.detail', $book->id) }}"
           class="group data-card hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden">
            <div class="relative">
                <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://via.placeholder.com/150' }}"
                     alt="{{ $book->judul }}"
                     class="w-full h-44 sm:h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                @if($book->kategori)
                <span class="absolute top-2 right-2 badge-info text-xs">{{ $book->kategori->nama }}</span>
                @endif
            </div>
            <div class="p-3">
                <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ \Illuminate\Support\Str::limit($book->judul, 25) }}</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 truncate">{{ $book->penulis }}</p>
            </div>
        </a>
        @empty
        <div class="col-span-full py-16 text-center">
            <svg class="w-16 h-16 mx-auto text-slate-300 dark:text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            <p class="text-slate-500 dark:text-slate-400 font-medium">Tidak ada buku ditemukan</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="pagination-wrapper">
        {{ $books->links() }}
    </div>
@endsection
