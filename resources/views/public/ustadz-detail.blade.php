@extends('layouts.app')

@section('title', $ustadz->nama_ustadz)

@section('content')
@php
    $waNumber = null;
    if ($ustadz->telepon) {
        $digits = preg_replace('/\D/', '', $ustadz->telepon);

        // Normalisasi: ubah awalan 0 menjadi 62 agar dikenali WA
        if (\Illuminate\Support\Str::startsWith($digits, '0')) {
            $digits = '62' . ltrim(substr($digits, 1), '0');
        }

        $waNumber = $digits;
    }

    $waMessage = $ustadz->nama_ustadz
        ? rawurlencode("Assalamu'alaikum Ustadz {$ustadz->nama_ustadz}, saya tertarik untuk berdiskusi atau mengundang terkait jadwal ceramah.")
        : rawurlencode("Assalamu'alaikum, saya ingin berdiskusi terkait jadwal ceramah.");
@endphp
<div class="px-4 py-8 sm:px-6 lg:px-8">
    <!-- Back Button -->
    <a href="{{ route('public.ustadzs') }}" class="inline-flex items-center text-teal-600 hover:text-teal-700 font-semibold mb-6">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Daftar Ustadz
    </a>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Image & Bio -->
        <div class="lg:col-span-2">
            <!-- Image -->
            <div class="card-3d overflow-hidden mb-8">
                @if($ustadz->foto)
                    <img src="{{ asset('storage/' . $ustadz->foto) }}" alt="{{ $ustadz->nama_ustadz }}"
                         class="w-full h-96 object-cover">
                @else
                    <div class="w-full h-96 bg-gradient-to-br from-emerald-100 to-teal-100 flex items-center justify-center">
                        <svg class="w-32 h-32 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                @endif
            </div>

            <!-- Bio & Info -->
            <div class="card-3d p-8 mb-8">
                <h2 class="text-3xl font-bold gradient-text mb-2">{{ $ustadz->nama_ustadz }}</h2>

                @if($ustadz->spesialisasi)
                    <p class="text-lg text-teal-700 font-semibold mb-6">{{ $ustadz->spesialisasi }}</p>
                @endif

                @if($ustadz->bio)
                    <div class="prose prose-sm max-w-none mb-6">
                        <p class="text-gray-700 leading-relaxed text-lg">{{ $ustadz->bio }}</p>
                    </div>
                @else
                    <p class="text-gray-500 italic">Belum ada biodata</p>
                @endif

                <!-- Divider -->
                <div class="border-t border-gray-200 pt-6 mt-6">
                    <!-- Additional Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Status</h3>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                ✓ Terdaftar
                            </span>
                        </div>

                        @if($ustadz->user && $ustadz->user->email)
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Email</h3>
                                <a href="mailto:{{ $ustadz->user->email }}" class="text-teal-600 hover:text-teal-700 font-medium break-all">
                                    {{ $ustadz->user->email }}
                                </a>
                            </div>
                        @endif

                        @if($ustadz->telepon)
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Telepon/WhatsApp</h3>
                                <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank" class="text-teal-600 hover:text-teal-700 font-medium">
                                    {{ $ustadz->telepon }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Quick Info & Jadwal -->
        <div>
            <!-- Quick Info Card -->
            <div class="card-3d p-6 mb-8 sticky top-24">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Informasi Singkat</h3>

                <div class="space-y-4">
                    <!-- Nama -->
                    <div>
                        <p class="text-sm text-gray-500 font-semibold">NAMA LENGKAP</p>
                        <p class="text-gray-900 font-medium">{{ $ustadz->nama_ustadz }}</p>
                    </div>

                    <!-- Spesialisasi -->
                    @if($ustadz->spesialisasi)
                        <div>
                            <p class="text-sm text-gray-500 font-semibold">SPESIALISASI</p>
                            <p class="text-gray-900 font-medium">{{ $ustadz->spesialisasi }}</p>
                        </div>
                    @endif

                    <!-- Jadwal Count -->
                    <div class="bg-emerald-50 p-4 rounded-lg border-l-4 border-emerald-600">
                        <p class="text-sm text-gray-500 font-semibold">JADWAL MENDATANG</p>
                        <p class="text-3xl font-bold text-emerald-600">{{ $jadwals->count() }}</p>
                    </div>

                    <!-- Contact Buttons -->
                    <div class="space-y-3 pt-2">
                        @if($ustadz->telepon)
                            <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white py-3 px-4 rounded-lg font-bold text-center transition-all duration-200 shadow-lg hover:shadow-xl hover:scale-105 active:scale-95">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                </svg>
                                💬 Hubungi via WhatsApp
                            </a>
                        @else
                            <div class="w-full bg-gray-100 text-gray-500 py-3 px-4 rounded-lg font-semibold text-center text-sm cursor-not-allowed">
                                💬 Nomor WhatsApp tidak tersedia
                            </div>
                        @endif
                        @if($ustadz->user && $ustadz->user->email)
                            <a href="mailto:{{ $ustadz->user->email }}" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white py-3 px-4 rounded-lg font-bold text-center transition-all duration-200 shadow-lg hover:shadow-xl hover:scale-105 active:scale-95">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                📧 Hubungi via Email
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jadwal Section -->
    @if($jadwals->count() > 0)
        <div class="mt-12">
            <h2 class="text-3xl font-bold gradient-text mb-6">Jadwal Ceramah Mendatang</h2>

            <!-- Responsive Grid Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($jadwals as $jadwal)
                    <div class="card-3d p-6 h-full flex flex-col">
                        <!-- Header: Kategori + Status -->
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h4 class="text-lg font-bold text-gray-900">{{ $jadwal->kategori->nama ?? 'Ceramah' }}</h4>
                                <div class="mt-2 flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-teal-50 text-teal-700 rounded-lg text-xs font-semibold border border-teal-100">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $jadwal->tanggal->format('d M Y') }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-emerald-50 text-emerald-700 rounded-lg text-xs font-semibold border border-emerald-100">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ \Carbon\Carbon::parse($jadwal->waktu)->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Terjadwal</span>
                        </div>

                        <!-- Masjid Name -->
                        <div class="flex items-center gap-2 text-sm text-gray-700 mb-3">
                            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m-1 4h1M9 7a3 3 0 016 0m0 0a3 3 0 016 0"/></svg>
                            <span class="font-medium truncate">{{ $jadwal->masjid->nama_masjid ?? 'Masjid Tidak Tersedia' }}</span>
                        </div>

                        <!-- Notes (optional) -->
                        @if($jadwal->catatan)
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $jadwal->catatan }}</p>
                        @endif

                        <!-- Footer: CTA -->
                        <div class="mt-auto pt-3 border-t border-gray-100">
                            <a href="{{ route('public.masjid.show', $jadwal->masjid_id) }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white px-4 py-2 rounded-lg font-semibold text-sm transition-all duration-200 shadow-md hover:shadow-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m-1 4h1M9 7a3 3 0 016 0m0 0a3 3 0 016 0"/></svg>
                                Lihat Detail Masjid
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="mt-12 card-3d p-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-3">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <p class="text-gray-600 text-lg">Belum ada jadwal ceramah yang dijadwalkan</p>
        </div>
    @endif
</div>
@endsection
