@extends('layouts.app')

@section('title', 'Jadwal Ceramah')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <!-- Header Section -->
    <div class="text-center mb-8 sm:mb-12">
        <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-2xl sm:rounded-3xl shadow-xl sm:shadow-2xl mb-4 sm:mb-6 transform hover:scale-105 transition-transform">
            <svg class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold gradient-text mb-3 sm:mb-4">Jadwal Ceramah</h1>
        <p class="text-gray-600 text-sm sm:text-base md:text-lg arabic-text">جدول المحاضرات</p>
    </div>

    <!-- Navigation Buttons -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8 sm:mb-12 max-w-2xl mx-auto">
        <a href="{{ route('public.masjids') }}" class="group card-3d p-4 sm:p-6 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="inline-flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-2xl shadow-lg mb-3 sm:mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m-1 4h1M9 7a3 3 0 016 0m0 0a3 3 0 016 0"/>
                </svg>
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2">Daftar Masjid</h3>
            <p class="text-sm text-gray-600 mb-3 sm:mb-4">Lihat profil dan informasi semua masjid</p>
            <span class="inline-flex items-center text-teal-600 font-semibold text-sm hover:text-teal-700">
                Jelajahi Masjid →
            </span>
        </a>

        <a href="{{ route('public.ustadzs') }}" class="group card-3d p-4 sm:p-6 text-center hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="inline-flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl shadow-lg mb-3 sm:mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM4 20h16a2 2 0 002-2v-2a3 3 0 00-5.856-1.487M4 10a3 3 0 015.856 1.487M4 20h16a2 2 0 002-2v-2a3 3 0 00-5.856-1.487"/>
                </svg>
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2">Daftar Ustadz</h3>
            <p class="text-sm text-gray-600 mb-3 sm:mb-4">Temukan dan lihat profil semua ustadz</p>
            <span class="inline-flex items-center text-emerald-600 font-semibold text-sm hover:text-emerald-700">
                Jelajahi Ustadz →
            </span>
        </a>
    </div>

    <!-- Jadwal Masjid Section -->
    <div class="mb-8 sm:mb-12">
        <div class="flex items-center gap-2 sm:gap-4 mb-4 sm:mb-6">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-lg sm:rounded-xl flex items-center justify-center shadow-md sm:shadow-lg flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <h2 class="text-xl sm:text-2xl md:text-3xl font-bold gradient-text">Jadwal Masjid</h2>
        </div>

        @if($jadwalsMasjid->count() > 0)
        <div class="max-h-[800px] sm:max-h-[1000px] md:max-h-[1200px] overflow-y-auto pr-2 mb-6 sm:mb-8 custom-scrollbar" id="jadwal-masjid-container" style="scrollbar-width: thin; scrollbar-color: #0d9488 #f1f1f1;">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                @foreach($jadwalsMasjid as $jadwal)
                <div class="card-3d p-4 sm:p-6 hover:scale-105 transition-transform duration-300">
                    <!-- Masjid Header -->
                    <div class="flex items-start justify-between mb-3 sm:mb-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 sm:gap-3 mb-2">
                                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-teal-400 to-emerald-500 rounded-lg sm:rounded-xl flex items-center justify-center shadow-md sm:shadow-lg flex-shrink-0">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-base sm:text-lg font-bold text-gray-900 truncate">{{ $jadwal->masjid->nama_masjid }}</h3>
                                    <p class="text-xs text-gray-500 truncate">{{ $jadwal->masjid->kota }}</p>
                                </div>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-600 mt-2 line-clamp-2">{{ $jadwal->masjid->alamat }}</p>
                        </div>
                    </div>

                    <!-- Date & Time -->
                    <div class="bg-gradient-to-r from-teal-50 to-emerald-50 rounded-xl p-4 mb-4 border border-teal-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-teal-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="font-semibold text-gray-800">{{ $jadwal->tanggal->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-teal-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="font-semibold text-gray-800">{{ date('H:i', strtotime($jadwal->waktu)) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Ustadz Info -->
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-teal-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="text-sm font-semibold text-gray-700">{{ $jadwal->ustadz->nama_lengkap }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-teal-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span class="text-sm text-gray-600">{{ $jadwal->kategori->nama_kategori }}</span>
                        </div>
                    </div>

                    <!-- Confirmation Status -->
                    @if(isset($jadwal->konfirmasi_ustadz))
                        <div class="mb-4">
                            @if($jadwal->konfirmasi_ustadz == 'pending')
                                <span class="badge-3d bg-yellow-100 text-yellow-800 border-yellow-200">⏳ Menunggu Konfirmasi</span>
                            @elseif($jadwal->konfirmasi_ustadz == 'diterima')
                                <span class="badge-3d bg-green-100 text-green-800 border-green-200">✅ Diterima</span>
                            @elseif($jadwal->konfirmasi_ustadz == 'ditolak')
                                <span class="badge-3d bg-red-100 text-red-800 border-red-200">❌ Ditolak</span>
                            @endif
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('public.masjid.show', $jadwal->masjid_id) }}"
                           class="flex-1 text-center px-4 py-2 bg-teal-50 text-teal-700 rounded-lg hover:bg-teal-100 transition-colors text-sm font-medium no-underline">
                            Detail Masjid
                        </a>
                        <a href="{{ route('public.ustadz.availability', $jadwal->ustadz_id) }}"
                           class="flex-1 text-center px-4 py-2 bg-emerald-50 text-emerald-700 rounded-lg hover:bg-emerald-100 transition-colors text-sm font-medium no-underline">
                            Ketersediaan
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @if($jadwalsMasjid->count() > 10)
                <div class="mt-4 sm:mt-6 text-center">
                    <p class="text-xs sm:text-sm text-gray-500">Total {{ $jadwalsMasjid->count() }} jadwal. Scroll untuk melihat lebih banyak.</p>
                </div>
            @endif
        </div>
        @else
            <!-- Empty State -->
            <div class="card-3d p-12 text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-6">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada jadwal masjid</h3>
                <p class="text-gray-500">Jadwal masjid akan muncul di sini</p>
            </div>
        @endif
    </div>

    <!-- Ketersediaan Ustadz Section -->
    <div class="mb-8 sm:mb-12">
        <div class="flex items-center gap-2 sm:gap-4 mb-4 sm:mb-6">
            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-lg sm:rounded-xl flex items-center justify-center shadow-md sm:shadow-lg flex-shrink-0">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <h2 class="text-xl sm:text-2xl md:text-3xl font-bold gradient-text">Ketersediaan Ustadz/Ustadzah</h2>
        </div>

        @if($ustadzsPaginated->count() > 0)
        <div class="max-h-[800px] sm:max-h-[1000px] md:max-h-[1200px] overflow-y-auto pr-2 mb-6 sm:mb-8 custom-scrollbar" id="ustadz-container" style="scrollbar-width: thin; scrollbar-color: #0d9488 #f1f1f1;">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                @foreach($ustadzsPaginated as $item)
                <a href="{{ route('public.ustadz.availability', $item['ustadz']->id) }}"
                   class="card-3d p-4 sm:p-6 hover:scale-105 transition-transform duration-300 cursor-pointer block no-underline">
                    <!-- Ustadz Header -->
                    <div class="flex items-start gap-3 sm:gap-4 mb-3 sm:mb-4">
                        @if($item['ustadz']->foto)
                            <img src="{{ Storage::url($item['ustadz']->foto) }}" alt="Foto" class="w-12 h-12 sm:w-16 sm:h-16 rounded-lg sm:rounded-xl object-cover shadow-md flex-shrink-0">
                        @else
                            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-lg sm:rounded-xl flex items-center justify-center text-white font-bold text-lg sm:text-xl shadow-md flex-shrink-0">
                                {{ substr($item['ustadz']->nama_lengkap, 0, 1) }}
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base sm:text-lg font-bold text-gray-900 mb-1 truncate">{{ $item['ustadz']->nama_lengkap }}</h3>
                            @if($item['ustadz']->spesialisasi_materi)
                                <p class="text-xs text-teal-600 mb-2 line-clamp-2">{{ $item['ustadz']->spesialisasi_materi }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Availability Dates -->
                    <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-xl p-4 mb-4 border border-emerald-100">
                        <div class="flex items-center gap-3 mb-3">
                            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="font-semibold text-gray-800 text-sm">Tersedia pada:</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @php
                                $tanggalDisplay = array_slice($item['tanggal'], 0, 3);
                                $remainingCount = count($item['tanggal']) - 3;
                            @endphp
                            @foreach($tanggalDisplay as $tanggal)
                                @php
                                    $dateObj = is_string($tanggal) ? \Carbon\Carbon::parse($tanggal) : $tanggal;
                                @endphp
                                <span class="px-3 py-1.5 bg-white rounded-lg text-xs font-medium text-emerald-700 border border-emerald-200 shadow-sm">
                                    {{ $dateObj->format('d M Y') }}
                                </span>
                            @endforeach
                            @if($remainingCount > 0)
                                <span class="px-3 py-1.5 bg-emerald-100 rounded-lg text-xs font-medium text-emerald-800 border border-emerald-300">
                                    +{{ $remainingCount }} lainnya
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500 mt-3">
                            Total: <span class="font-semibold">{{ count($item['tanggal']) }}</span> tanggal tersedia
                        </p>
                    </div>

                    <!-- Click Indicator -->
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-center gap-2 text-emerald-600 font-medium text-sm">
                        <span>Klik untuk lihat detail ketersediaan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
                @endforeach
            </div>
            @if($ustadzsPaginated->count() > 10)
                <div class="mt-4 sm:mt-6 text-center">
                    <p class="text-xs sm:text-sm text-gray-500">Total {{ $ustadzsPaginated->count() }} ustadz/ustadzah. Scroll untuk melihat lebih banyak.</p>
                </div>
            @endif
        </div>
        @else
            <!-- Empty State -->
            <div class="card-3d p-12 text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-6">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada ketersediaan ustadz/ustadzah</h3>
                <p class="text-gray-500">Ketersediaan ustadz/ustadzah akan muncul di sini</p>
            </div>
        @endif
    </div>
</div>
@endsection
