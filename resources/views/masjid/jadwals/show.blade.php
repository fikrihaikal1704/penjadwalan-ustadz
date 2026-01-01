@extends('layouts.app')

@section('title', 'Detail Jadwal')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <x-back-button url="{{ route('masjid.jadwals.index') }}" text="Kembali ke Daftar Jadwal" />
    
    <div class="mt-6">
        <div class="card-3d p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold gradient-text mb-2">Detail Jadwal</h1>
                    <p class="text-gray-600 text-sm">Informasi lengkap jadwal ceramah</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('masjid.jadwals.edit', $jadwal) }}" class="btn-primary text-white px-4 py-2 rounded-lg text-sm font-medium">
                        Edit Jadwal
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Informasi Jadwal -->
                <div class="bg-gradient-to-br from-teal-50 to-emerald-50 rounded-xl p-6 border-2 border-teal-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Informasi Jadwal
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Tanggal</label>
                            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $jadwal->tanggal->format('d M Y') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Waktu</label>
                            <p class="text-lg font-semibold text-gray-900 mt-1">{{ date('H:i', strtotime($jadwal->waktu)) }} WIB</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Status</label>
                            <div class="mt-1">
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                    {{ $jadwal->status == 'terjadwal' ? 'bg-green-100 text-green-800' : 
                                       ($jadwal->status == 'selesai' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($jadwal->status) }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600">Konfirmasi Ustadz</label>
                            <div class="mt-1">
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full
                                    {{ $jadwal->konfirmasi_ustadz == 'diterima' ? 'bg-green-100 text-green-800' : 
                                       ($jadwal->konfirmasi_ustadz == 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ ucfirst($jadwal->konfirmasi_ustadz ?? 'pending') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Ustadz -->
                <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-6 border-2 border-emerald-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Informasi Ustadz/Ustadzah
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Nama Ustadz/Ustadzah</label>
                            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $jadwal->ustadz->nama_lengkap }}</p>
                        </div>
                        @if($jadwal->ustadz->spesialisasi_materi)
                        <div>
                            <label class="text-sm font-medium text-gray-600">Spesialisasi</label>
                            <p class="text-base text-gray-700 mt-1">{{ $jadwal->ustadz->spesialisasi_materi }}</p>
                        </div>
                        @endif
                        @if($jadwal->ustadz->telepon)
                        <div>
                            <label class="text-sm font-medium text-gray-600">Telepon</label>
                            <p class="text-base text-gray-700 mt-1">{{ $jadwal->ustadz->telepon }}</p>
                        </div>
                        @endif
                        <div>
                            <a href="{{ route('masjid.ustadzs.show', $jadwal->ustadz->id) }}" class="text-teal-600 hover:text-teal-800 font-medium text-sm flex items-center gap-2">
                                <span>Lihat Profil Lengkap</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Informasi Tema -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border-2 border-blue-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Informasi Tema
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-600">Kategori Tema</label>
                            <p class="text-lg font-semibold text-gray-900 mt-1">{{ $jadwal->kategori->nama_kategori }}</p>
                        </div>
                        @if($jadwal->kategori->deskripsi)
                        <div>
                            <label class="text-sm font-medium text-gray-600">Deskripsi</label>
                            <p class="text-base text-gray-700 mt-1">{{ $jadwal->kategori->deskripsi }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Catatan & Info Tambahan -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6 border-2 border-purple-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Catatan & Informasi Tambahan
                    </h2>
                    <div class="space-y-4">
                        @if($jadwal->catatan)
                        <div>
                            <label class="text-sm font-medium text-gray-600">Catatan</label>
                            <p class="text-base text-gray-700 mt-1 leading-relaxed">{{ $jadwal->catatan }}</p>
                        </div>
                        @else
                        <p class="text-sm text-gray-500 italic">Tidak ada catatan</p>
                        @endif
                        <div>
                            <label class="text-sm font-medium text-gray-600">Dibuat</label>
                            <p class="text-sm text-gray-600 mt-1">{{ $jadwal->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        @if($jadwal->updated_at != $jadwal->created_at)
                        <div>
                            <label class="text-sm font-medium text-gray-600">Diperbarui</label>
                            <p class="text-sm text-gray-600 mt-1">{{ $jadwal->updated_at->format('d M Y, H:i') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

