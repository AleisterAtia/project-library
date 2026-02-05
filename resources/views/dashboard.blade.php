@extends('layouts.public')

@section('title', 'Dashboard Saya')

@section('content')
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard Peminjaman') }}
            </h2>
        </div>
    </div>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 px-4 sm:px-0">
                <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm font-medium">Sedang Dipinjam</div>
                    <div class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $loans->where('status', 'borrowed')->count() }} <span class="text-sm font-normal text-gray-400">Buku</span>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border-l-4 border-green-500">
                    <div class="text-gray-500 text-sm font-medium">Riwayat Kembali</div>
                    <div class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $loans->where('status', 'returned')->count() }} <span class="text-sm font-normal text-gray-400">Buku</span>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-xl mx-4 sm:mx-0 border border-gray-100">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                        <h3 class="font-bold text-lg text-gray-800">📚 Buku Saya</h3>
                        <a href="{{ route('explore') }}" class="bg-blue-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg hover:bg-blue-700 transition shadow-lg shadow-blue-500/30 flex items-center gap-2">
                            <span>+</span> Pinjam Buku Baru
                        </a>
                    </div>
                    
                    @if($loans->isEmpty())
                        <div class="text-center py-16 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada buku</h3>
                            <p class="mt-1 text-sm text-gray-500">Mulai petualangan membacamu hari ini.</p>
                            <div class="mt-6">
                                <a href="{{ route('explore') }}" class="text-blue-600 hover:text-blue-500 font-medium">
                                    Jelajahi Koleksi &rarr;
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="overflow-x-auto rounded-lg border border-gray-100">
                            <table class="w-full text-sm text-left text-gray-500">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                                    <tr>
                                        <th class="px-6 py-4 font-bold">Judul Buku</th>
                                        <th class="px-6 py-4 font-bold">Tanggal Pinjam</th>
                                        <th class="px-6 py-4 font-bold">Tenggat Waktu</th>
                                        <th class="px-6 py-4 font-bold">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($loans as $loan)
                                    <tr class="bg-white hover:bg-gray-50 transition duration-150">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-14 bg-gray-200 rounded flex-shrink-0 overflow-hidden">
                                                    @if($loan->book->cover_image)
                                                        <img src="{{ asset('storage/' . $loan->book->cover_image) }}" class="w-full h-full object-cover">
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="font-bold text-gray-900 text-base">{{ $loan->book->title }}</div>
                                                    <div class="text-xs text-gray-500">{{ $loan->book->author }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded border border-gray-200">
                                                {{ \Carbon\Carbon::parse($loan->borrow_date)->format('d M Y') }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($loan->return_date)->format('d M Y') }}</span>
                                                @if(now() > $loan->return_date && $loan->status == 'borrowed')
                                                    <span class="text-red-600 text-xs font-bold animate-pulse mt-1">⚠️ Terlambat!</span>
                                                @elseif($loan->status == 'borrowed')
                                                    <span class="text-blue-600 text-xs mt-1 font-medium">Sisa: {{ ceil(now()->floatDiffInDays($loan->return_date, false)) }} hari</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($loan->status == 'borrowed')
                                                <span class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span>
                                                    Sedang Dipinjam
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                                    Dikembalikan
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection