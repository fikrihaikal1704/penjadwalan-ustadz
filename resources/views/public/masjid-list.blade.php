@extends('layouts.app')

@section('title', 'Daftar Masjid')

@section('content')
<div class="px-4 py-8 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-12">
        <h1 class="text-4xl sm:text-5xl font-bold gradient-text mb-4">Daftar Masjid</h1>
        <p class="text-gray-600 text-lg">Temukan dan lihat profil semua masjid yang terdaftar di sistem kami</p>
    </div>

    @if($masjids->count() > 0)
        <!-- Grid Masjid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($masjids as $masjid)
                <div class="card-3d overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 h-full">
                    <!-- Image -->
                    <div class="relative h-48 bg-gradient-to-br from-teal-100 to-emerald-100 overflow-hidden">
                        @if($masjid->foto)
                            <img src="{{ asset('storage/' . $masjid->foto) }}" alt="{{ $masjid->nama_masjid }}"
                                 class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-20 h-20 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m-1 4h1M9 7a3 3 0 016 0m0 0a3 3 0 016 0"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            {{ $masjid->nama_masjid }}
                        </h3>

                        <!-- Location -->
                        <div class="flex items-start space-x-2 mb-3 text-sm text-gray-600">
                            <svg class="w-5 h-5 text-teal-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <div>
                                @if($masjid->kota)
                                    <p>{{ $masjid->kota }}@if($masjid->provinsi), {{ $masjid->provinsi }}@endif</p>
                                @else
                                    <p class="text-gray-400">Lokasi tidak tersedia</p>
                                @endif
                            </div>
                        </div>

                        <!-- Description -->
                        @if($masjid->deskripsi)
                            <p class="text-sm text-gray-600 line-clamp-2 mb-4">{{ $masjid->deskripsi }}</p>
                        @endif

                        <!-- Contact -->
                        @if($masjid->telepon)
                            <div class="flex items-center space-x-2 text-sm text-gray-600 mb-4">
                                <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 00.948.684l1.498 7.989a1 1 0 00.502.756l4.306 2.553a1 1 0 00.514.131c.664 0 1.259-.334 1.606-.893l6.207-11.01a1 1 0 00.131-.514c0-.663-.335-1.259-.893-1.606l-4.306-2.553a1 1 0 00-.756-.502L7.672 3.248A1 1 0 006.996 2.564L6.684 2.016A2 2 0 004.703 2H5a2 2 0 00-2 2z"/>
                                </svg>
                                <span>{{ $masjid->telepon }}</span>
                            </div>
                        @endif

                        <!-- Google Maps Preview -->
                        @if($masjid->latitude && $masjid->longitude)
                            <div class="mb-4 rounded-lg overflow-hidden border-2 border-gray-200">
                                <iframe
                                    src="https://maps.google.com/maps?q={{ $masjid->latitude }},{{ $masjid->longitude }}&z=15&output=embed"
                                    width="100%"
                                    height="150"
                                    style="border:0;"
                                    loading="lazy">
                                </iframe>
                            </div>
                            <a href="https://www.google.com/maps?q={{ $masjid->latitude }},{{ $masjid->longitude }}"
                               target="_blank"
                               onclick="event.stopPropagation()"
                               class="block w-full bg-white border-2 border-teal-600 text-teal-600 hover:bg-teal-50 py-2 rounded-lg font-semibold text-sm transition-all duration-200 shadow-sm hover:shadow-md text-center mb-2 cursor-pointer pointer-events-auto">
                                📍 Buka di Google Maps
                            </a>
                        @endif

                        <!-- Button Lihat Detail -->
                        <a href="{{ route('public.masjid.show', $masjid->id) }}"
                           class="block w-full bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white py-2 rounded-lg font-semibold text-sm transition-all duration-200 shadow-md hover:shadow-lg text-center cursor-pointer pointer-events-auto">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($masjids->hasPages())
            <div class="mt-8">
                {{ $masjids->links() }}
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-teal-100 rounded-full mb-4">
                <svg class="w-12 h-12 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m-1 4h1M9 7a3 3 0 016 0m0 0a3 3 0 016 0"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Masjid</h3>
            <p class="text-gray-600 mb-6">Masjid akan muncul di sini setelah terdaftar di sistem</p>
        </div>
    @endif
</div>
@endsection
