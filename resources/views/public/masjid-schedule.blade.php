@extends('layouts.app')

@section('title', 'Jadwal Ceramah - ' . $masjid->nama_masjid)

@section('content')
<div class="px-4 py-6 sm:px-0">
    <!-- Back Button -->
    <x-back-button url="{{ route('public.schedule') }}" text="Kembali ke Jadwal Publik" />
    
    <!-- Masjid Info Card -->
    <div class="card-3d p-6 sm:p-8 mb-8">
        <div class="flex flex-col lg:flex-row items-start space-y-6 lg:space-y-0 lg:space-x-8">
            <!-- Masjid Photo/Icon -->
            @if($masjid->foto)
                <div class="w-full lg:w-72 lg:flex-shrink-0 mb-4 lg:mb-0">
                    <img src="{{ Storage::url($masjid->foto) }}" 
                         alt="{{ $masjid->nama_masjid }}" 
                         class="w-full h-56 sm:h-64 lg:h-80 object-cover rounded-2xl shadow-2xl border-4 border-white">
                </div>
            @else
                <div class="w-full lg:w-72 lg:flex-shrink-0 mb-4 lg:mb-0 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-2xl border-4 border-white h-56 sm:h-64 lg:h-80">
                    <svg class="w-20 h-20 sm:w-24 sm:h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
            @endif
            
            <!-- Masjid Info -->
            <div class="flex-1 min-w-0 w-full lg:w-auto">
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 mb-6">{{ $masjid->nama_masjid }}</h1>
                
                <div class="space-y-5">
                    @if($masjid->alamat)
                        <div class="flex items-start gap-5">
                            <div class="flex-shrink-0 mt-0.5">
                                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-gray-600 leading-relaxed text-base sm:text-lg">{{ $masjid->alamat }}</p>
                            </div>
                        </div>
                    @endif
                    
                    @if($masjid->kota || $masjid->provinsi)
                        <div class="flex items-start gap-5">
                            <div class="flex-shrink-0 mt-0.5">
                                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-gray-500 text-base sm:text-lg">
                                    @if($masjid->kota){{ $masjid->kota }}@endif
                                    @if($masjid->kota && $masjid->provinsi), @endif
                                    @if($masjid->provinsi){{ $masjid->provinsi }}@endif
                                </p>
                            </div>
                        </div>
                    @endif
                    
                    @if($masjid->telepon)
                        <div class="flex items-center gap-5">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <span class="text-gray-600 text-base sm:text-lg">{{ $masjid->telepon }}</span>
                        </div>
                    @endif
                </div>
                
                @if($masjid->deskripsi)
                    <div class="pt-6 mt-6 border-t border-gray-200">
                        <p class="text-gray-700 leading-relaxed text-base sm:text-lg">{{ $masjid->deskripsi }}</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Maps Section -->
        @if($masjid->latitude && $masjid->longitude)
        <div class="card-3d p-6 sm:p-8 mb-8" id="maps-container" style="position: relative; z-index: 1;">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
                <span class="bg-gradient-to-r from-teal-100 to-emerald-100 px-4 py-2 rounded-lg border-2 border-teal-300 shadow-sm text-teal-800 font-semibold">Lokasi Masjid</span>
            </h2>
            <div class="relative rounded-xl overflow-hidden border-2 border-teal-200 shadow-lg" style="position: relative; z-index: 1;">
                <div id="map" style="height: 350px; width: 100%; position: relative; z-index: 1;"></div>
            </div>
            <div class="mt-4 flex gap-3">
                <a href="https://www.google.com/maps?q={{ $masjid->latitude }},{{ $masjid->longitude }}" 
                   target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors text-sm font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Buka di Google Maps
                </a>
            </div>
        </div>
        @endif
            </div>
        </div>
    </div>

    <!-- Jadwal Mendatang Section -->
    <div class="mb-8">
        <div class="mb-6">
            <h2 class="text-3xl font-bold gradient-text mb-2">Jadwal Ceramah Mendatang</h2>
            <p class="text-gray-600 text-sm">Jadwal ceramah yang akan datang di masjid ini</p>
        </div>

        <!-- Jadwal Mendatang List -->
        @if(isset($jadwalsMendatang) && $jadwalsMendatang->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($jadwalsMendatang as $jadwal)
                    <div class="card-3d p-6 hover:scale-105 transition-transform duration-300">
                        <!-- Date & Time Header -->
                        <div class="bg-gradient-to-r from-teal-50 to-emerald-50 rounded-xl p-4 mb-4 border border-teal-100">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="font-bold text-gray-800">{{ $jadwal->tanggal->format('d M Y') }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="font-bold text-gray-800">{{ date('H:i', strtotime($jadwal->waktu)) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Badge Ketersediaan Tanggal -->
                        @if(isset($jadwal->is_tanggal_tersedia))
                            <div class="mb-3">
                                @if($jadwal->is_tanggal_tersedia)
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-green-100 text-green-800 border border-green-200">
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Tanggal Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        Tanggal Tidak Tersedia
                                    </span>
                                @endif
                            </div>
                        @endif
                        
                        <!-- Ustadz Info -->
                        <div class="space-y-3 mb-4">
                            <div class="flex items-center gap-4">
                                @if($jadwal->ustadz->foto)
                                    <img src="{{ Storage::url($jadwal->ustadz->foto) }}" alt="Foto" class="w-12 h-12 rounded-xl object-cover shadow-md flex-shrink-0">
                                @else
                                    <div class="w-12 h-12 bg-gradient-to-br from-teal-400 to-emerald-500 rounded-xl flex items-center justify-center text-white font-bold shadow-md flex-shrink-0">
                                        {{ substr($jadwal->ustadz->nama_lengkap, 0, 1) }}
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold text-gray-900 truncate">{{ $jadwal->ustadz->nama_lengkap }}</p>
                                    @if($jadwal->ustadz->spesialisasi_materi)
                                        <p class="text-sm text-teal-600 truncate">{{ $jadwal->ustadz->spesialisasi_materi }}</p>
                                    @endif
                                </div>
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
                        
                        <!-- Action Button -->
                        <a href="{{ route('public.ustadz.availability', $jadwal->ustadz_id) }}" 
                           class="block w-full text-center px-4 py-2 bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-lg hover:from-emerald-600 hover:to-teal-700 transition-all duration-300 text-sm font-medium shadow-md">
                            Lihat Profil Ustadz
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="card-3d p-12 text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-6">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada jadwal ceramah mendatang</h3>
                <p class="text-gray-500">Masjid ini belum memiliki jadwal ceramah yang akan datang</p>
            </div>
        @endif
    </div>

    <!-- Jadwal Sudah Lewat Section -->
    @if(isset($jadwalsSudahLewat) && $jadwalsSudahLewat->count() > 0)
    <div class="mb-8">
        <div class="mb-6">
            <h2 class="text-3xl font-bold gradient-text mb-2">Riwayat Jadwal Ceramah</h2>
            <p class="text-gray-600 text-sm">Jadwal ceramah yang sudah lewat di masjid ini</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($jadwalsSudahLewat as $jadwal)
                <div class="card-3d p-6 opacity-75 hover:opacity-100 transition-opacity duration-300">
                    <!-- Date & Time Header -->
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-4 mb-4 border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="font-bold text-gray-700">{{ $jadwal->tanggal->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="font-bold text-gray-700">{{ date('H:i', strtotime($jadwal->waktu)) }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Ustadz Info -->
                    <div class="space-y-3 mb-4">
                        <div class="flex items-center gap-4">
                            @if($jadwal->ustadz->foto)
                                <img src="{{ Storage::url($jadwal->ustadz->foto) }}" alt="Foto" class="w-12 h-12 rounded-xl object-cover shadow-md flex-shrink-0">
                            @else
                                <div class="w-12 h-12 bg-gradient-to-br from-gray-400 to-gray-500 rounded-xl flex items-center justify-center text-white font-bold shadow-md flex-shrink-0">
                                    {{ substr($jadwal->ustadz->nama_lengkap, 0, 1) }}
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-gray-700 truncate">{{ $jadwal->ustadz->nama_lengkap }}</p>
                                @if($jadwal->ustadz->spesialisasi_materi)
                                    <p class="text-sm text-gray-500 truncate">{{ $jadwal->ustadz->spesialisasi_materi }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span class="text-sm text-gray-500">{{ $jadwal->kategori->nama_kategori }}</span>
                        </div>
                    </div>
                    
                    <!-- Status Badge -->
                    <div class="mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                            <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            Sudah Lewat
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Gallery Section -->
    @if(isset($galleries) && $galleries->count() > 0)
    <div class="mt-8">
        <div class="mb-6">
            <h2 class="text-3xl font-bold gradient-text mb-2">Galeri {{ $masjid->nama_masjid }}</h2>
            <p class="text-gray-600 text-sm">Koleksi foto masjid</p>
        </div>
        
        <div class="card-3d p-6">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($galleries as $gallery)
                    <div class="group relative aspect-square overflow-hidden rounded-lg bg-white border-2 border-gray-200 cursor-pointer hover:shadow-lg transition-all hover:border-teal-400">
                        @if($gallery->gambar)
                            @php
                                $imagePath = 'storage/' . $gallery->gambar;
                            @endphp
                            <img src="{{ asset($imagePath) }}" 
                                 alt="{{ $gallery->judul ?? 'Galeri' }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                 loading="lazy"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="w-full h-full bg-gray-100 flex items-center justify-center" style="display: none;">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @else
                            <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                        @if($gallery->judul)
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-3">
                                <p class="text-white text-xs font-medium truncate w-full">{{ $gallery->judul }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            
            @if(method_exists($galleries, 'hasPages') && $galleries->hasPages())
                <div class="mt-6">
                    {{ $galleries->links() }}
                </div>
            @endif
        </div>
    </div>
    @endif
</div>

@if($masjid->latitude && $masjid->longitude)
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    .custom-popup .leaflet-popup-content-wrapper {
        padding: 0 !important;
        border-radius: 10px !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15) !important;
        overflow: hidden !important;
        background: transparent !important;
    }
    
    .custom-popup .leaflet-popup-content {
        margin: 0 !important;
        width: auto !important;
    }
    
    .custom-popup .leaflet-popup-tip {
        background: white !important;
        border: 1px solid #e5e7eb !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
    }
    
    .custom-popup .leaflet-popup-close-button {
        display: none !important;
    }
    
    /* Force gradient background on header */
    .masjid-popup-header,
    .custom-popup .masjid-popup-header {
        background: linear-gradient(135deg, #0d9488 0%, #059669 100%) !important;
        background-image: linear-gradient(135deg, #0d9488 0%, #059669 100%) !important;
    }
    
    /* Force white background on body */
    .masjid-popup-body,
    .custom-popup .masjid-popup-body {
        background: white !important;
        background-color: white !important;
    }
    
    /* Ensure text is visible */
    .masjid-popup-header h3,
    .custom-popup .masjid-popup-header h3 {
        color: white !important;
    }
    
    /* Custom masjid icon styling */
    .custom-masjid-icon {
        background: transparent !important;
        border: none !important;
    }
    
    /* Ensure maps container doesn't overlap navbar */
    #maps-container {
        position: relative;
        z-index: 1;
    }
    
    #map {
        position: relative;
        z-index: 1;
    }
    
    /* Leaflet popup z-index - harus lebih tinggi dari navbar tapi tidak overlap */
    .leaflet-popup {
        z-index: 1000 !important;
    }
    
    .leaflet-container {
        z-index: 1;
        position: relative;
    }
    
    /* Pastikan maps tidak sticky atau fixed */
    #maps-container {
        position: relative !important;
        top: auto !important;
    }
    
    /* Styling untuk label lokasi masjid di atas marker - Masjid yang sedang dilihat */
    .masjid-location-label-current {
        background: rgba(255, 255, 255, 0.95) !important;
        border: 2px solid #0d9488 !important;
        border-radius: 6px !important;
        padding: 4px 8px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        color: #0d9488 !important;
        box-shadow: 0 2px 8px rgba(13, 148, 136, 0.3) !important;
        white-space: nowrap !important;
        max-width: 200px !important;
        text-align: center !important;
        pointer-events: none !important;
    }
    
    .masjid-location-label-current::before {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-top: 6px solid #0d9488;
    }
    
    /* Styling untuk label lokasi masjid di atas marker - Masjid lain */
    .masjid-location-label-other {
        background: rgba(255, 255, 255, 0.95) !important;
        border: 2px solid #6b7280 !important;
        border-radius: 6px !important;
        padding: 4px 8px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        color: #6b7280 !important;
        box-shadow: 0 2px 8px rgba(107, 114, 128, 0.2) !important;
        white-space: nowrap !important;
        max-width: 200px !important;
        text-align: center !important;
        pointer-events: none !important;
    }
    
    .masjid-location-label-other::before {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-top: 6px solid #6b7280;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentLat = {{ $masjid->latitude }};
    const currentLng = {{ $masjid->longitude }};
    
    // Initialize map centered on current masjid with zoom level 15 (focused on current masjid)
    const map = L.map('map', {
        zoomControl: true,
        scrollWheelZoom: true
    }).setView([currentLat, currentLng], 15);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);
    
    // Function to create popup HTML for masjid
    function createMasjidPopup(masjid, isCurrent = false) {
        const headerBg = isCurrent 
            ? 'linear-gradient(135deg, #0d9488 0%, #059669 100%)' 
            : 'linear-gradient(135deg, #6b7280 0%, #4b5563 100%)';
        
        return `
            <div class="masjid-popup-wrapper" style="min-width: 280px; max-width: 380px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                <div class="masjid-popup-header" style="background: ${headerBg} !important; padding: 14px 18px; border-radius: 10px 10px 0 0; position: relative; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <button class="masjid-popup-close-btn" onclick="this.closest('.leaflet-popup-content-wrapper').parentElement.remove()" 
                            style="position: absolute; top: 10px; right: 10px; background: rgba(255,255,255,0.25); border: none; color: white; width: 26px; height: 26px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; transition: all 0.2s; line-height: 1; z-index: 10;"
                            onmouseover="this.style.background='rgba(255,255,255,0.35)'; this.style.transform='scale(1.1)'"
                            onmouseout="this.style.background='rgba(255,255,255,0.25)'; this.style.transform='scale(1)'"
                            title="Tutup">×</button>
                    <h3 style="color: white !important; font-size: 20px; font-weight: 700; margin: 0; padding-right: 35px; line-height: 1.4; text-shadow: 0 1px 2px rgba(0,0,0,0.1);">${masjid.nama_masjid}</h3>
                </div>
                <div class="masjid-popup-body" style="background: white !important; padding: 18px; border-radius: 0 0 10px 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.12); border-top: 3px solid ${isCurrent ? '#0d9488' : '#6b7280'};">
                    ${masjid.alamat ? `
                        <div style="display: flex; align-items: flex-start; gap: 12px;">
                            <div style="flex-shrink: 0; margin-top: 2px;">
                                <svg style="width: 20px; height: 20px; color: ${isCurrent ? '#0d9488' : '#6b7280'};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <p style="color: #374151; font-size: 14px; line-height: 1.7; margin: 0; word-wrap: break-word; flex: 1;">${masjid.alamat}</p>
                        </div>
                    ` : ''}
                    ${(masjid.kota || masjid.provinsi) ? `
                        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e5e7eb;">
                            <p style="color: #6b7280; font-size: 13px; margin: 0; line-height: 1.6;">
                                ${masjid.kota || ''}${masjid.kota && masjid.provinsi ? ', ' : ''}${masjid.provinsi || ''}
                            </p>
                        </div>
                    ` : ''}
                </div>
            </div>
        `;
    }
    
    // Add all masjids markers
    @if(isset($allMasjids) && $allMasjids->count() > 0)
        @php
            $masjidsData = $allMasjids->map(function($m) use ($masjid) {
                return [
                    'id' => $m->id,
                    'nama_masjid' => $m->nama_masjid,
                    'alamat' => $m->alamat ?? '',
                    'kota' => $m->kota ?? '',
                    'provinsi' => $m->provinsi ?? '',
                    'latitude' => (float)$m->latitude,
                    'longitude' => (float)$m->longitude,
                    'is_current' => $m->id == $masjid->id
                ];
            })->values();
        @endphp
        const allMasjids = @json($masjidsData);
        
        allMasjids.forEach(function(masjid) {
            const isCurrent = masjid.id === {{ $masjid->id }};
        
            // Create custom icon for current masjid (teal, larger) and others (gray, smaller)
            const iconColor = isCurrent ? '#0d9488' : '#6b7280';
            const iconSize = isCurrent ? 40 : 30;
            const iconBorder = isCurrent ? 4 : 3;
            const iconFontSize = isCurrent ? 22 : 18;
            const iconAnchorX = isCurrent ? 20 : 15;
            const iconAnchorY = isCurrent ? 40 : 30;
            
            const icon = L.divIcon({
                className: 'custom-masjid-icon',
                html: `<div style="background: ${iconColor}; width: ${iconSize}px; height: ${iconSize}px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: ${iconBorder}px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
                    <div style="transform: rotate(45deg); color: white; font-size: ${iconFontSize}px; line-height: ${iconSize}px; text-align: center;">🕌</div>
                </div>`,
                iconSize: [iconSize, iconSize],
                iconAnchor: [iconAnchorX, iconAnchorY],
                popupAnchor: [0, -iconAnchorY]
            });
            
            const marker = L.marker([masjid.latitude, masjid.longitude], { icon: icon }).addTo(map);
            
            // Add permanent label above marker showing jalan/lokasi
            if (masjid.alamat) {
                // Extract jalan name from alamat (take first part before comma or first 30 chars)
                let jalanLabel = masjid.alamat;
                if (jalanLabel.includes(',')) {
                    jalanLabel = jalanLabel.split(',')[0].trim();
                }
                if (jalanLabel.length > 30) {
                    jalanLabel = jalanLabel.substring(0, 30) + '...';
                }
                
                // Adjust label offset based on icon size
                const labelOffset = isCurrent ? -45 : -35;
                const labelClass = isCurrent ? 'masjid-location-label-current' : 'masjid-location-label-other';
                
                marker.bindTooltip(jalanLabel, {
                    permanent: true,
                    direction: 'top',
                    className: labelClass,
                    offset: [0, labelOffset]
                });
            }
            
            const popupHTML = createMasjidPopup(masjid, isCurrent);
            
            marker.bindPopup(popupHTML, {
                maxWidth: 380,
                className: 'custom-popup',
                closeButton: false
            });
            
            // Open popup for current masjid
            if (isCurrent) {
                marker.openPopup();
            }
        });
        
        // Ensure map is focused on current masjid after all markers are added
        map.setView([currentLat, currentLng], 15);
    @else
        // Fallback: only show current masjid if no other masjids
        const icon = L.divIcon({
            className: 'custom-masjid-icon',
            html: `<div style="background: #0d9488; width: 40px; height: 40px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 4px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
                <div style="transform: rotate(45deg); color: white; font-size: 22px; line-height: 40px; text-align: center;">🕌</div>
            </div>`,
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -40]
        });
        
        const marker = L.marker([currentLat, currentLng], { icon: icon }).addTo(map);
        
        // Add permanent label above marker showing jalan/lokasi
        @if($masjid->alamat)
            @php
                $jalanLabel = $masjid->alamat;
                if (strpos($jalanLabel, ',') !== false) {
                    $jalanLabel = trim(explode(',', $jalanLabel)[0]);
                }
                if (strlen($jalanLabel) > 30) {
                    $jalanLabel = substr($jalanLabel, 0, 30) . '...';
                }
            @endphp
            marker.bindTooltip('{{ addslashes($jalanLabel) }}', {
                permanent: true,
                direction: 'top',
                className: 'masjid-location-label-current',
                offset: [0, -45]
            });
        @endif
        
        const popupHTML = createMasjidPopup({
            nama_masjid: '{{ $masjid->nama_masjid }}',
            alamat: '{{ $masjid->alamat ?? '' }}',
            kota: '{{ $masjid->kota ?? '' }}',
            provinsi: '{{ $masjid->provinsi ?? '' }}'
        }, true);
        
        marker.bindPopup(popupHTML, {
            maxWidth: 380,
            className: 'custom-popup',
            closeButton: false
        }).openPopup();
    @endif
});
</script>
@endif
@endsection


