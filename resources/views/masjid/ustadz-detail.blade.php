@extends('layouts.app')

@section('title', 'Profil Ustadz')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <!-- Back Button -->
    <x-back-button url="{{ route('masjid.ustadzs') }}" text="Kembali ke Daftar Ustadz" />
    
    <!-- Profile Card -->
    <div class="card-3d p-6 sm:p-8 mb-6">
        <div class="flex flex-col sm:flex-row items-start space-y-4 sm:space-y-0 sm:space-x-6">
            <!-- Photo -->
            @if($ustadz->foto)
                <img src="{{ Storage::url($ustadz->foto) }}" alt="Foto" class="h-32 w-32 rounded-2xl object-cover shadow-xl border-4 border-white">
            @else
                <div class="h-32 w-32 rounded-2xl bg-gradient-to-br from-teal-400 to-emerald-500 flex items-center justify-center text-white text-5xl font-bold shadow-xl border-4 border-white">
                    {{ substr($ustadz->nama_lengkap, 0, 1) }}
                </div>
            @endif
            
            <!-- Profile Info -->
            <div class="flex-1 min-w-0">
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-3">{{ $ustadz->nama_lengkap }}</h1>
                @if($ustadz->spesialisasi_materi)
                    <div class="inline-block mb-4">
                        <span class="badge-3d bg-gradient-to-r from-teal-100 to-emerald-100 text-teal-800 border-teal-200 text-base px-4 py-2">
                            {{ $ustadz->spesialisasi_materi }}
                        </span>
                    </div>
                @endif
                
                @if($ustadz->bio)
                    <p class="text-gray-700 mb-4 leading-relaxed">{{ $ustadz->bio }}</p>
                @endif
                
                @if($ustadz->pendidikan)
                    <div class="mb-4">
                        <h3 class="font-semibold text-gray-900 mb-2 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span>Pendidikan:</span>
                        </h3>
                        <p class="text-gray-700 mr-7">{{ $ustadz->pendidikan }}</p>
                    </div>
                @endif
                
                @if($ustadz->telepon)
                    <div class="flex items-center space-x-2 text-gray-600">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>{{ $ustadz->telepon }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-4 mb-6">
        <a href="{{ route('public.ustadz.availability', $ustadz->id) }}" 
           class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-6 py-4 rounded-xl font-semibold text-base shadow-lg transform hover:scale-105 transition-all duration-300 text-center border-2 border-emerald-400/30 hover:border-emerald-400/50">
            <span class="flex items-center justify-center space-x-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                <span>Lihat Ketersediaan Ustadz</span>
            </span>
        </a>
    </div>

    <!-- Gallery Section -->
    @if(isset($galleries) && $galleries->count() > 0)
    <div class="card-3d p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3">
            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Galeri {{ $ustadz->nama_lengkap }}
        </h2>
        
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
        
        <div class="mt-6 text-center">
            <a href="{{ route('public.ustadz.availability', $ustadz->id) }}" class="text-teal-600 hover:text-teal-800 font-medium text-sm inline-flex items-center gap-2">
                <span>Lihat Semua Foto</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
    @endif
</div>
@endsection
