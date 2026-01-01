@extends('layouts.app')

@section('title', $masjid->nama_masjid)

@section('content')
<div class="px-4 py-8 sm:px-6 lg:px-8">
    <!-- Back Button -->
    <a href="{{ route('public.masjids') }}" class="inline-flex items-center text-teal-600 hover:text-teal-700 font-semibold mb-6">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Daftar Masjid
    </a>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Image & Basic Info -->
        <div class="lg:col-span-2">
            <!-- Image -->
            <div class="card-3d overflow-hidden mb-8">
                @if($masjid->foto)
                    <img src="{{ asset('storage/' . $masjid->foto) }}" alt="{{ $masjid->nama_masjid }}"
                         class="w-full h-96 object-cover">
                @else
                    <div class="w-full h-96 bg-gradient-to-br from-teal-100 to-emerald-100 flex items-center justify-center">
                        <svg class="w-32 h-32 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m-1 4h1M9 7a3 3 0 016 0m0 0a3 3 0 016 0"/>
                        </svg>
                    </div>
                @endif
            </div>

            <!-- Description -->
            <div class="card-3d p-8 mb-8">
                <h2 class="text-3xl font-bold gradient-text mb-6">{{ $masjid->nama_masjid }}</h2>

                @if($masjid->deskripsi)
                    <div class="prose prose-sm max-w-none mb-6">
                        <p class="text-gray-700 leading-relaxed text-lg">{{ $masjid->deskripsi }}</p>
                    </div>
                @endif

                <!-- Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-gray-200 pt-6">
                    <!-- Alamat -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Alamat</h3>
                        <p class="text-gray-900 font-medium">
                            @if($masjid->alamat)
                                {{ $masjid->alamat }}
                            @else
                                <span class="text-gray-400">Tidak tersedia</span>
                            @endif
                        </p>
                    </div>

                    <!-- Kota -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Kota</h3>
                        <p class="text-gray-900 font-medium">
                            @if($masjid->kota)
                                {{ $masjid->kota }}
                            @else
                                <span class="text-gray-400">Tidak tersedia</span>
                            @endif
                        </p>
                    </div>

                    <!-- Provinsi -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Provinsi</h3>
                        <p class="text-gray-900 font-medium">
                            @if($masjid->provinsi)
                                {{ $masjid->provinsi }}
                            @else
                                <span class="text-gray-400">Tidak tersedia</span>
                            @endif
                        </p>
                    </div>

                    <!-- Telepon -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Telepon</h3>
                        @if($masjid->telepon)
                            <a href="tel:{{ $masjid->telepon }}" class="text-teal-600 hover:text-teal-700 font-medium">
                                {{ $masjid->telepon }}
                            </a>
                        @else
                            <span class="text-gray-400">Tidak tersedia</span>
                        @endif
                    </div>
                </div>

                <!-- Google Maps Section -->
                @if($masjid->latitude && $masjid->longitude)
                    <div class="mt-8 border-t border-gray-200 pt-8">
                        <h3 class="text-xl font-semibold text-gray-900 mb-4">📍 Lokasi di Google Maps</h3>

                        <!-- Map Embed -->
                        <div class="rounded-lg overflow-hidden border-2 border-gray-200 mb-4">
                            <iframe
                                src="https://maps.google.com/maps?q={{ $masjid->latitude }},{{ $masjid->longitude }}&z=15&output=embed"
                                width="100%"
                                height="300"
                                style="border:0;"
                                loading="lazy"
                                allowfullscreen>
                            </iframe>
                        </div>

                        <!-- Open in Maps Button -->
                        <a href="https://www.google.com/maps?q={{ $masjid->latitude }},{{ $masjid->longitude }}"
                           target="_blank"
                           class="inline-flex items-center justify-center w-full bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white py-3 px-6 rounded-lg font-semibold transition-all duration-200 shadow-lg hover:shadow-xl">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Buka di Google Maps
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column - Quick Info & Jadwal -->
        <div>
            <!-- Quick Info Card -->
            <div class="card-3d p-6 mb-8 sticky top-24">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Informasi Singkat</h3>

                <div class="space-y-4">
                    <!-- Nama Masjid -->
                    <div>
                        <p class="text-sm text-gray-500 font-semibold">NAMA MASJID</p>
                        <p class="text-gray-900 font-medium">{{ $masjid->nama_masjid }}</p>
                    </div>

                    <!-- Contact -->
                    @if($masjid->user && $masjid->user->email)
                        <div>
                            <p class="text-sm text-gray-500 font-semibold">EMAIL</p>
                            <a href="mailto:{{ $masjid->user->email }}" class="text-teal-600 hover:text-teal-700 font-medium break-all">
                                {{ $masjid->user->email }}
                            </a>
                        </div>
                    @endif

                    <!-- Jadwal Count -->
                    <div class="bg-teal-50 p-4 rounded-lg border-l-4 border-teal-600">
                        <p class="text-sm text-gray-500 font-semibold">JADWAL MENDATANG</p>
                        <p class="text-3xl font-bold text-teal-600">{{ $jadwals->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jadwal Section -->
    @if($jadwals->count() > 0)
        <div class="mt-12">
            <h2 class="text-3xl font-bold gradient-text mb-6">Jadwal Ceramah Mendatang</h2>

            <div class="space-y-4">
                @foreach($jadwals as $jadwal)
                    <div class="card-3d p-6 border-l-4 border-teal-600">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <h4 class="text-lg font-bold text-gray-900">{{ $jadwal->kategori->nama ?? 'Ceramah' }}</h4>
                                <p class="text-sm text-gray-600">
                                    <svg class="w-4 h-4 inline mr-1 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $jadwal->tanggal->format('d M Y') }} - {{ $jadwal->waktu->format('H:i') }}
                                </p>
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                Terjadwal
                            </span>
                        </div>

                        @if($jadwal->catatan)
                            <p class="text-gray-700 text-sm mb-3">{{ $jadwal->catatan }}</p>
                        @endif

                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="font-medium">{{ $jadwal->ustadz->nama_ustadz ?? 'Ustadz Tidak Tersedia' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="mt-12 card-3d p-8 text-center">
            <p class="text-gray-600 text-lg">Belum ada jadwal ceramah yang dijadwalkan</p>
        </div>
    @endif
</div>
@endsection
