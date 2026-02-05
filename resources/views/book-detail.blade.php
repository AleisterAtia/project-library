@extends('layouts.public')

@section('title', $book->title . ' - Perpustakaan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ url('/') }}" class="hover:text-blue-600 transition">Beranda</a>
            </li>
            <li>/</li>
            <li>
                <a href="{{ route('explore') }}" class="hover:text-blue-600 transition">Jelajahi</a>
            </li>
            <li>/</li>
            <li aria-current="page">
                <span class="text-gray-900 font-medium truncate max-w-[200px]">{{ $book->title }}</span>
            </li>
        </ol>
    </nav>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="md:flex">
            
            <div class="md:w-1/3 bg-gray-50 p-8 flex items-center justify-center">
                <div class="relative shadow-2xl rounded-lg rotate-1 hover:rotate-0 transition duration-500">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-64 rounded-lg object-cover">
                    @else
                        <div class="w-64 h-96 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                            No Cover
                        </div>
                    @endif
                </div>
            </div>

            <div class="p-8 md:w-2/3 md:p-12">
                
                <div class="flex items-center gap-3 mb-4">
                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                        {{ $book->category->name }}
                    </span>
                    
                    @if($book->stock > 0)
                        <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                            Tersedia ({{ $book->stock }} Kopi)
                        </span>
                    @else
                        <span class="bg-red-100 text-red-800 text-xs font-bold px-3 py-1 rounded-full">
                            Stok Habis
                        </span>
                    @endif
                </div>

                <h1 class="text-4xl font-extrabold text-gray-900 leading-tight mb-2">{{ $book->title }}</h1>
                <p class="text-xl text-gray-500 mb-8 font-light">karya <span class="font-medium text-gray-800">{{ $book->author }}</span></p>

                <div class="grid grid-cols-2 gap-6 mb-8 border-t border-b border-gray-100 py-6">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Lokasi Rak</p>
                        <p class="text-gray-900 font-medium text-lg">{{ $book->shelf_location ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold">Terakhir Diupdate</p>
                        <p class="text-gray-900 font-medium">{{ $book->updated_at->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="mb-10">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">Sinopsis</h3>
                    <div class="prose text-gray-600 leading-relaxed">
                        {!! nl2br(e($book->description)) !!}
                    </div>
                </div>

                <div class="mt-8 border-t border-gray-100 pt-8">
                    
                    @if($book->stock > 0)
                        <div x-data="{ 
                            days: 7, 
                            get returnDate() {
                                let date = new Date();
                                date.setDate(date.getDate() + parseInt(this.days));
                                return date.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
                            }
                        }" class="bg-blue-50 p-6 rounded-xl border border-blue-100">
                            
                            <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                📅 Atur Durasi Peminjaman
                            </h3>
                        
                            <form action="{{ route('loan.store', $book->id) }}" method="POST">
                                @csrf
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Mau pinjam berapa lama?</label>
                                        <select name="duration" x-model="days" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 cursor-pointer">
                                            <option value="3">3 Hari (Cepat)</option>
                                            <option value="7">7 Hari (Standar)</option>
                                            <option value="14">14 Hari (Lama)</option>
                                        </select>
                                    </div>
                        
                                    <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                                        <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Wajib Dikembalikan Pada:</p>
                                        <p class="text-lg font-bold text-blue-600 mt-1" x-text="returnDate"></p>
                                    </div>
                                </div>
                        
                                @auth
                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition transform hover:-translate-y-1 flex justify-center items-center gap-2">
                                        <span>📖</span> Konfirmasi Peminjaman
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="block w-full text-center bg-gray-800 hover:bg-gray-900 text-white font-bold py-3 px-8 rounded-xl shadow-lg transition">
                                        🔒 Login untuk Meminjam
                                    </a>
                                @endauth
                            </form>
                        </div>
                    @else
                        <div class="bg-red-50 p-6 rounded-xl border border-red-100 text-center">
                            <p class="text-red-600 font-medium mb-4">Mohon maaf, stok buku ini sedang kosong.</p>
                            <button disabled class="w-full bg-gray-300 text-gray-500 font-bold py-3 px-8 rounded-xl cursor-not-allowed">
                                🚫 Tidak Tersedia
                            </button>
                        </div>
                    @endif

                    <div class="mt-4">
                        <a href="{{ route('explore') }}" class="block w-full text-center border border-gray-300 text-gray-700 font-bold py-3 px-8 rounded-xl hover:bg-gray-50 transition">
                            Kembali ke Daftar Buku
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-4 rounded-lg shadow-xl animate-bounce z-50">
        ✅ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="fixed bottom-4 right-4 bg-red-500 text-white px-6 py-4 rounded-lg shadow-xl z-50">
        ⚠️ {{ session('error') }}
    </div>
@endif

@endsection