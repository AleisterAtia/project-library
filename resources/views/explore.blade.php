@extends('layouts.public')

{{-- Ubah Judul Tab Browser sesuai Halaman --}}
@section('title', request()->routeIs('home') ? 'Beranda - Perpustakaan Nasional' : 'Jelajahi Koleksi Buku')

@section('content')

    {{-- ================================================================= --}}
    {{-- LOGIKA PENTING: Banner HANYA muncul jika nama rutenya 'home'      --}}
    {{-- ================================================================= --}}
    @if(request()->routeIs('home'))
    
        <div class="relative bg-gray-900 h-[500px] flex items-center justify-center mb-10 overflow-hidden">
            {{-- Background Image --}}
            <div class="absolute inset-0">
                <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=2070&auto=format&fit=crop" 
                     alt="Library Background" 
                     class="w-full h-full object-cover opacity-60"> 
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>
            </div>

            {{-- Text Content Banner --}}
            <div class="relative z-10 max-w-4xl mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-6xl font-extrabold text-white tracking-tight mb-4 drop-shadow-lg">
                    Perpustakaan Nasional
                </h1>
                <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-2xl mx-auto font-light leading-relaxed">
                    Jelajahi jutaan koleksi buku, jurnal, dan referensi digital.
                </p>

                {{-- Search Bar Kecil di Banner --}}
                <div class="bg-white/10 backdrop-blur-md p-2 rounded-2xl border border-white/20 shadow-2xl max-w-2xl mx-auto">
                    <form action="{{ route('explore') }}" method="GET" class="flex flex-col md:flex-row gap-2">
                        <input type="text" name="search" placeholder="Cari buku..." class="w-full bg-white/90 border-0 pl-4 py-3 rounded-xl text-gray-900" value="{{ request('search') }}">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold">Cari</button>
                    </form>
                </div>
            </div>
        </div>

    @else
        {{-- ========================================================= --}}
        {{-- JIKA DI HALAMAN 'JELAJAHI': Banner DIBUANG / DISEMBUNYIKAN --}}
        {{-- ========================================================= --}}
        
        {{-- Kita beri sedikit jarak (margin top) agar tidak nempel navbar --}}
        <div class="mt-8"></div>
        
    @endif


    {{-- ========================================================= --}}
    {{-- BAGIAN DAFTAR BUKU (Ini akan selalu muncul)               --}}
    {{-- ========================================================= --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            
            {{-- Form Pencarian Utama --}}
            <form action="{{ route('explore') }}" method="GET" class="mb-8 flex flex-col md:flex-row gap-4">
                <div class="relative flex-grow">
                    <input type="text" name="search" placeholder="Cari judul atau penulis..." 
                           class="w-full border border-gray-300 px-4 py-3 rounded-lg focus:ring-2 focus:ring-blue-500" 
                           value="{{ request('search') }}">
                </div>
                <select name="category" class="border border-gray-300 px-4 py-3 rounded-lg bg-white" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
                    Cari Buku
                </button>
            </form>

            {{-- Grid Buku --}}
            @if($books->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($books as $book)
                        {{-- Kartu Buku Disini --}}
                        <div class="group border border-gray-200 rounded-xl overflow-hidden hover:shadow-xl transition duration-300 bg-white">
                            <div class="relative overflow-hidden h-56">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500">No Image</div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-gray-900 truncate">{{ $book->title }}</h3>
                                <p class="text-gray-500 text-sm mb-4">{{ $book->author }}</p>
                                <a href="{{ route('book.show', $book->slug) }}" class="text-blue-600 text-sm font-semibold hover:underline">Detail &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8">{{ $books->links() }}</div>
            @else
                <div class="text-center py-12 text-gray-500">Buku tidak ditemukan.</div>
            @endif
        </div>
    </div>
@endsection