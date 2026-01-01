@extends('layouts.app')

@section('title', 'Dashboard Ustadz/Ustadzah')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <!-- Header -->
    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold gradient-text mb-2">Dashboard Ustadz/Ustadzah</h1>
        <p class="text-sm sm:text-base text-gray-600 arabic-text">لوحة تحكم الأستاذ</p>
    </div>

    @if(!$ustadz)
        <!-- Profile Warning -->
        <div class="card-3d p-8 mb-8 text-center bg-gradient-to-br from-yellow-50 to-orange-50 border-l-4 border-yellow-500">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-yellow-100 rounded-full mb-4">
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-3">Profil Belum Lengkap</h2>
            <p class="text-gray-600 mb-6">Silakan lengkapi profil Anda terlebih dahulu untuk menggunakan dashboard.</p>
            <a href="{{ route('ustadz.profile') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-200 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Lengkapi Profil Sekarang
            </a>
        </div>
    @else
        <!-- Ustadz Profile Card -->
        <div class="card-3d p-4 sm:p-6 mb-6 sm:mb-8 bg-gradient-to-br from-white to-teal-50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3 sm:gap-4 flex-1 min-w-0">
                    @if($ustadz->foto)
                        <img src="{{ Storage::url($ustadz->foto) }}" alt="Foto" class="h-16 w-16 sm:h-20 sm:w-20 rounded-xl sm:rounded-2xl object-cover shadow-lg border-2 sm:border-4 border-white flex-shrink-0">
                    @else
                        <div class="h-16 w-16 sm:h-20 sm:w-20 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-xl sm:rounded-2xl flex items-center justify-center text-white text-xl sm:text-2xl font-bold shadow-xl border-2 sm:border-4 border-white flex-shrink-0">
                            {{ substr($ustadz->nama_lengkap, 0, 1) }}
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <h2 class="text-lg sm:text-2xl font-bold text-gray-900 mb-1 truncate">{{ $ustadz->nama_lengkap }}</h2>
                        @if($ustadz->spesialisasi_materi)
                            <p class="text-teal-700 font-medium mb-1 text-sm sm:text-base truncate">{{ $ustadz->spesialisasi_materi }}</p>
                        @endif
                        @if($ustadz->telepon)
                            <p class="text-gray-500 text-xs sm:text-sm flex items-center gap-1">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span class="truncate">{{ $ustadz->telepon }}</span>
                            </p>
                        @endif
                    </div>
                </div>
                <a href="{{ route('ustadz.profile') }}" class="btn-primary text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-xl font-medium text-xs sm:text-sm whitespace-nowrap flex items-center justify-center gap-2 sm:gap-3 w-full sm:w-auto">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Edit Profil</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Jadwal Mendatang -->
        <div class="card-3d p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-0 mb-4 sm:mb-6">
                <h2 class="text-lg sm:text-xl font-bold text-gray-900">Jadwal Mendatang</h2>
                <a href="{{ route('ustadz.jadwals') }}" class="text-teal-600 hover:text-teal-800 font-medium text-xs sm:text-sm flex items-center gap-2 self-start sm:self-auto">
                    <span>Lihat Semua</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            @if($upcomingJadwals->count() > 0)
                <div class="space-y-3 sm:space-y-4">
                    @foreach($upcomingJadwals as $jadwal)
                        <div class="bg-gradient-to-r from-teal-50 to-emerald-50 rounded-xl p-3 sm:p-4 border-l-4 border-teal-500 hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-gray-900 mb-1.5 text-sm sm:text-base truncate">{{ $jadwal->masjid->nama_masjid }}</h3>
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:gap-3 gap-1.5 text-xs sm:text-sm text-gray-600 mb-2">
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-teal-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span>{{ $jadwal->tanggal->format('d M Y') }}</span>
                                        </span>
                                        <span class="flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-teal-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span>{{ date('H:i', strtotime($jadwal->waktu)) }}</span>
                                        </span>
                                    </div>
                                    <p class="text-xs sm:text-sm text-gray-500 truncate">📖 {{ $jadwal->kategori->nama_kategori }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('ustadz.jadwals') }}" class="mt-3 sm:mt-4 inline-block text-teal-600 hover:text-teal-700 font-medium text-xs sm:text-sm">
                    Lihat Semua Jadwal →
                </a>
            @else
                <div class="text-center py-6 sm:py-8">
                    <div class="inline-flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 bg-gray-100 rounded-full mb-3 sm:mb-4">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-gray-500 text-xs sm:text-sm">Tidak ada jadwal mendatang</p>
                </div>
            @endif
        </div>

        <!-- Kelola Ketersediaan -->
        <a href="{{ route('ustadz.ketersediaan') }}" class="card-3d p-4 sm:p-6 lg:p-8 hover:scale-[1.02] transition-all duration-300 cursor-pointer block bg-gradient-to-br from-white to-teal-50 border-2 border-teal-100 hover:border-teal-300 mb-4 sm:mb-6">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 sm:gap-6">
                <div class="flex-1">
                    <div class="flex items-start gap-3 sm:gap-5 mb-3 sm:mb-4">
                        <div class="w-12 h-12 sm:w-16 sm:h-16 lg:w-20 lg:h-20 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-xl sm:rounded-2xl flex items-center justify-center shadow-xl flex-shrink-0">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 lg:w-10 lg:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h2 class="text-lg sm:text-2xl lg:text-3xl font-bold text-gray-900 mb-2 sm:mb-3">Kelola Ketersediaan</h2>
                            <p class="text-gray-600 text-xs sm:text-sm lg:text-base leading-relaxed">Atur tanggal ketersediaan Anda untuk ceramah. Masjid akan melihat ketersediaan Anda sebelum membuat jadwal.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 text-teal-600 font-medium mt-4 sm:mt-6 text-xs sm:text-sm">
                        <span>Klik untuk mengelola</span>
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </div>
        </a>

        <!-- Kelola Galeri -->
        <a href="{{ route('ustadz.gallery.index') }}" class="card-3d p-4 sm:p-6 lg:p-8 hover:scale-[1.02] transition-all duration-300 cursor-pointer block bg-gradient-to-br from-white to-emerald-50 border-2 border-emerald-100 hover:border-emerald-300">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 sm:gap-6">
                <div class="flex-1">
                    <div class="flex items-start gap-3 sm:gap-5 mb-3 sm:mb-4">
                        <div class="w-12 h-12 sm:w-16 sm:h-16 lg:w-20 lg:h-20 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl sm:rounded-2xl flex items-center justify-center shadow-xl flex-shrink-0">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 lg:w-10 lg:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h2 class="text-lg sm:text-2xl lg:text-3xl font-bold text-gray-900 mb-2 sm:mb-3">Kelola Galeri</h2>
                            <p class="text-gray-600 text-xs sm:text-sm lg:text-base leading-relaxed">Upload dan kelola foto galeri Anda. Foto dapat dilihat oleh masjid dan ustadz lainnya.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 text-emerald-600 font-medium mt-4 sm:mt-6 text-xs sm:text-sm">
                        <span>Klik untuk mengelola</span>
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- All Jadwals Link -->
    <div class="card-3d p-4 sm:p-6 text-center bg-gradient-to-r from-teal-50 to-emerald-50">
        <a href="{{ route('ustadz.jadwals') }}" class="inline-flex items-center gap-2 text-teal-700 hover:text-teal-800 font-semibold text-sm sm:text-base">
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <span>Lihat Semua Jadwal Ceramah</span>
        </a>
    </div>
</div>
@endsection
