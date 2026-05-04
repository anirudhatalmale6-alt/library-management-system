@extends('layouts.app')
@section('title', 'Kelola Buku')
@section('sidebar-brand', 'Petugas')

@section('sidebar-nav')
    <a href="{{ route('petugas.home') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"/></svg>
        </span>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('petugas.anggota') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </span>
        <span>Kelola Anggota</span>
    </a>
    <a href="{{ route('petugas.kategori') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
        </span>
        <span>Kelola Kategori</span>
    </a>
    <a href="{{ route('petugas.buku') }}" class="nav-link active">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </span>
        <span>Kelola Buku</span>
    </a>
    <a href="{{ route('petugas.peminjaman') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
        </span>
        <span>Peminjaman</span>
    </a>
    <a href="{{ route('petugas.pengembalian') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
        </span>
        <span>Pengembalian</span>
    </a>
    <a href="{{ route('petugas.denda') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
        <span>Kelola Denda</span>
    </a>
@endsection

@section('content')
    <div x-data="{
        showModal: false,
        isEdit: false,
        formAction: '{{ route('petugas.buku.store') }}',
        formMethod: '',
        formTitle: 'Tambah Buku',
        judul: '',
        penulis: '',
        penerbit: '',
        tahun_terbit: '',
        kategori_id: '',
        deskripsi: '',
        stok: '',
        openAdd() {
            this.isEdit = false;
            this.formAction = '{{ route('petugas.buku.store') }}';
            this.formMethod = '';
            this.formTitle = 'Tambah Buku';
            this.judul = '';
            this.penulis = '';
            this.penerbit = '';
            this.tahun_terbit = '';
            this.kategori_id = '';
            this.deskripsi = '';
            this.stok = '';
            this.showModal = true;
        },
        openEdit(data) {
            this.isEdit = true;
            this.formAction = '/dashboard/petugas/buku/update/' + data.id;
            this.formMethod = 'PUT';
            this.formTitle = 'Edit Buku';
            this.judul = data.judul;
            this.penulis = data.penulis;
            this.penerbit = data.penerbit ?? '';
            this.tahun_terbit = data.tahun_terbit ?? '';
            this.kategori_id = data.kategori_id;
            this.deskripsi = data.deskripsi ?? '';
            this.stok = data.stok;
            this.showModal = true;
        }
    }">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Kelola Buku</h2>
            <div class="flex flex-col sm:flex-row gap-3">
                <form method="GET" class="flex-1 sm:flex-none">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..." class="form-input sm:w-64">
                </form>
                <button @click="openAdd()" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Buku
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="data-card">
            <div class="data-card-body p-0">
                <div class="overflow-x-auto">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Cover</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bukus as $b)
                                <tr>
                                    <td>
                                        @if ($b->cover)
                                            <img src="{{ asset('storage/' . $b->cover) }}" alt="Cover" class="w-10 h-14 rounded-lg object-cover shadow-sm">
                                        @else
                                            <div class="w-10 h-14 rounded-lg bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="font-medium">{{ $b->judul }}</td>
                                    <td>{{ $b->penulis }}</td>
                                    <td>
                                        @if($b->kategori)
                                            <span class="badge-info">{{ $b->kategori->nama }}</span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="{{ $b->stok > 0 ? 'badge-success' : 'badge-danger' }}">{{ $b->stok }}</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <button @click="openEdit({{ json_encode($b) }})" class="btn-secondary text-xs px-3 py-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                Edit
                                            </button>

                                            @php
                                                $dipinjam = \App\Models\Peminjaman::where('buku_id', $b->id)
                                                    ->where('status', 'dipinjam')
                                                    ->count();
                                            @endphp

                                            @if ($dipinjam > 0)
                                                <span class="badge-neutral text-xs">Dipinjam</span>
                                            @else
                                                <form action="{{ route('petugas.buku.delete', $b->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-danger text-xs px-3 py-1.5">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-slate-400 dark:text-slate-500 py-8">Tidak ada data buku</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Menampilkan {{ $bukus->firstItem() ?? 0 }} - {{ $bukus->lastItem() ?? 0 }}
                dari {{ $bukus->total() }} data
            </p>
            <div class="pagination-wrapper">
                {{ $bukus->links() }}
            </div>
        </div>

        {{-- Modal Add/Edit --}}
        <div x-show="showModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm"
             @click.self="showModal = false"
             x-cloak>
            <div x-show="showModal"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white" x-text="formTitle"></h3>
                        <button @click="showModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <form :action="formAction" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="hidden" name="_method" :value="formMethod">

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Judul</label>
                            <input type="text" name="judul" x-model="judul" class="form-input" placeholder="Judul buku" required>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Penulis</label>
                                <input type="text" name="penulis" x-model="penulis" class="form-input" placeholder="Nama penulis" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Penerbit</label>
                                <input type="text" name="penerbit" x-model="penerbit" class="form-input" placeholder="Nama penerbit">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" x-model="tahun_terbit" class="form-input" placeholder="2024">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Kategori</label>
                                <select name="kategori_id" x-model="kategori_id" class="form-input" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($kategoris as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Deskripsi</label>
                            <textarea name="deskripsi" x-model="deskripsi" class="form-input" rows="3" placeholder="Deskripsi singkat buku"></textarea>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Stok</label>
                                <input type="number" name="stok" x-model="stok" class="form-input" placeholder="0" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Cover</label>
                                <input type="file" name="cover" class="form-input text-sm file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-500/20 dark:file:text-indigo-400 hover:file:bg-indigo-100">
                            </div>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="submit" class="btn-primary flex-1 justify-center">Simpan</button>
                            <button type="button" @click="showModal = false" class="btn-secondary flex-1 justify-center">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
