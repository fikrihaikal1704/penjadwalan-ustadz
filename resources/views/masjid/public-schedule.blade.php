@extends('layouts.app')

@section('title', 'Jadwal Publik')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <x-back-button url="{{ route('masjid.dashboard') }}" text="Kembali ke Dashboard" />
    
    <div class="mb-6 mt-4">
        <h1 class="text-3xl sm:text-4xl font-bold gradient-text mb-2">Jadwal Masjid</h1>
        <p class="text-gray-600 text-sm">Lihat jadwal publik masjid →</p>
    </div>
    
    <div class="card-3d p-6 mb-6 bg-gradient-to-br from-white to-teal-50">
        <h2 class="text-xl font-semibold mb-2 text-gray-900">{{ $masjid->nama_masjid }}</h2>
        <p class="text-gray-600">{{ $masjid->alamat }}, {{ $masjid->kota }}, {{ $masjid->provinsi }}</p>
        @if($masjid->telepon)
            <p class="text-gray-600 mt-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                {{ $masjid->telepon }}
            </p>
        @endif
    </div>
    
    <!-- Filter Section -->
    <div class="card-3d p-6 mb-6">
        <form method="GET" action="{{ route('masjid.public-schedule') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari</label>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Nama ustadz, tema..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                </div>
                
                <!-- Filter Ustadz -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ustadz/Ustadzah</label>
                    <select name="ustadz_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                        <option value="">Semua</option>
                        @if(isset($ustadzs) && $ustadzs->count() > 0)
                            @foreach($ustadzs as $ustadz)
                                <option value="{{ $ustadz->id }}" {{ request('ustadz_id') == $ustadz->id ? 'selected' : '' }}>{{ $ustadz->nama_lengkap }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                
                <!-- Filter Tanggal Dari -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Dari</label>
                    <input type="date" 
                           name="tanggal_dari" 
                           value="{{ request('tanggal_dari') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                </div>
                
                <!-- Filter Tanggal Sampai -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Sampai</label>
                    <input type="date" 
                           name="tanggal_sampai" 
                           value="{{ request('tanggal_sampai') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                </div>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition-colors font-medium">
                    Filter
                </button>
                <a href="{{ route('masjid.public-schedule') }}" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors font-medium text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>
    
    <div class="card-3d overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-r from-teal-500 to-emerald-600 border-b border-teal-600">
            <h2 class="text-xl font-bold text-white">Semua Jadwal</h2>
            <p class="text-sm text-white/90">Daftar semua jadwal ceramah masjid (termasuk yang sudah lewat dan akan datang)</p>
        </div>
        <div class="max-h-[800px] overflow-y-auto custom-scrollbar" style="scrollbar-width: thin; scrollbar-color: #0d9488 #f1f1f1;">
            <div class="divide-y divide-gray-200">
                @forelse($jadwals as $jadwal)
                <div class="p-6 hover:bg-teal-50/50 transition-colors">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-4 mb-3">
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="font-medium">{{ $jadwal->tanggal->format('d M Y') }}</span>
                                </div>
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="font-medium">{{ date('H:i', strtotime($jadwal->waktu)) }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 bg-gradient-to-br from-teal-400 to-emerald-500 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0 shadow-md">
                                    {{ strtoupper(substr($jadwal->ustadz->nama_lengkap, 0, 1)) }}
                                </div>
                                <h3 class="text-lg font-semibold text-gray-900">{{ $jadwal->ustadz->nama_lengkap }}</h3>
                            </div>
                            <div class="flex items-center gap-2 text-gray-600 mb-2">
                                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <span class="font-medium">{{ $jadwal->kategori->nama_kategori }}</span>
                            </div>
                            @if($jadwal->catatan)
                                <p class="text-gray-500 text-sm mt-2 bg-gray-50 p-3 rounded-lg border border-gray-200">{{ $jadwal->catatan }}</p>
                            @endif
                        </div>
                        @if(isset($jadwal->konfirmasi_ustadz))
                            <div>
                                @if($jadwal->konfirmasi_ustadz == 'diterima')
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-green-100 text-green-800">
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Diterima
                                    </span>
                                @elseif($jadwal->konfirmasi_ustadz == 'ditolak')
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-100 text-red-800">
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-yellow-100 text-yellow-800">
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                        Pending
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full mb-4 shadow-inner">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <p class="text-gray-600 font-medium text-lg mb-2">Belum ada jadwal</p>
                    <p class="text-gray-500 text-sm">Tidak ada jadwal ceramah yang tersedia</p>
                </div>
                @endforelse
            </div>
            @if($jadwals->count() > 10)
                <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-600">Menampilkan {{ $jadwals->count() }} jadwal. Scroll untuk melihat lebih banyak.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection


