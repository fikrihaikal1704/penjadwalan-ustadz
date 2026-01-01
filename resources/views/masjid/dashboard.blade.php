@extends('layouts.app')

@section('title', 'Dashboard Masjid')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold gradient-text mb-2">Dashboard Masjid</h1>
        <p class="text-gray-600 arabic-text">لوحة تحكم المسجد</p>
    </div>
    
    @if($masjid)
        <!-- Masjid Profile Card -->
        <div class="card-3d p-6 sm:p-8 mb-8 bg-gradient-to-br from-white to-teal-50">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <!-- Left Section: Icon and Info -->
                <div class="flex flex-col sm:flex-row items-start gap-5 flex-1 min-w-0">
                    <!-- Masjid Icon -->
                    <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-xl flex-shrink-0">
                        <svg class="w-10 h-10 sm:w-12 sm:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                    
                    <!-- Masjid Info -->
                    <div class="flex-1 min-w-0 w-full">
                        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">{{ $masjid->nama_masjid }}</h2>
                        
                        <div class="space-y-3">
                            @if($masjid->alamat || $masjid->kota || $masjid->provinsi)
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0 mt-0.5">
                                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
                                            @if($masjid->alamat){{ $masjid->alamat }}@endif
                                            @if($masjid->alamat && ($masjid->kota || $masjid->provinsi)), @endif
                                            @if($masjid->kota){{ $masjid->kota }}@endif
                                            @if($masjid->kota && $masjid->provinsi), @endif
                                            @if($masjid->provinsi){{ $masjid->provinsi }}@endif
                                        </p>
                                    </div>
                                </div>
                            @endif
                            
                            @if($masjid->telepon)
                                <div class="flex items-center gap-4">
                                    <div class="flex-shrink-0">
                                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                    <span class="text-gray-600 text-sm sm:text-base">{{ $masjid->telepon }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Right Section: Edit Button -->
                <div class="w-full lg:w-auto lg:flex-shrink-0">
                    <a href="{{ route('masjid.profile') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-medium text-sm sm:text-base w-full lg:w-auto flex items-center justify-center gap-3 hover:shadow-lg transition-shadow">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>Edit Profil</span>
                    </a>
                </div>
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
                <a href="{{ route('masjid.profile') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 border-2 border-teal-600 text-teal-600 rounded-lg hover:bg-teal-50 transition-colors text-sm font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Lokasi
                </a>
            </div>
        </div>
        @endif
    @endif

    <!-- Jadwal Section -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Jadwal Ceramah</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola jadwal masjid Anda</p>
        </div>
        <div class="flex gap-3 flex-wrap">
            <a href="{{ route('masjid.public-schedule') }}" class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white px-6 py-3 rounded-xl font-medium text-sm sm:text-base flex items-center justify-center gap-3 hover:shadow-lg transition-shadow whitespace-nowrap">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Jadwal Masjid</span>
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            <a href="{{ route('masjid.gallery.index') }}" class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-6 py-3 rounded-xl font-medium text-sm sm:text-base flex items-center justify-center gap-3 hover:shadow-lg transition-shadow whitespace-nowrap">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Galeri</span>
            </a>
            <a href="{{ route('masjid.jadwals.create') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-medium text-sm sm:text-base w-full sm:w-auto flex items-center justify-center gap-3 hover:shadow-lg transition-shadow whitespace-nowrap">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Jadwal</span>
            </a>
        </div>
    </div>

    <!-- Jadwal Table -->
    <div class="card-3d overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-r from-teal-500 to-emerald-600 border-b border-teal-600 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">Jadwal Mendatang</h2>
                    <p class="text-sm text-white/90">2 jadwal terbaru</p>
                </div>
            </div>
            <a href="{{ route('masjid.jadwals.index') }}" class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg font-medium text-sm flex items-center gap-2 transition-colors">
                <span>Lihat Semua</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="overflow-x-auto">
            <div class="max-h-[600px] overflow-y-auto custom-scrollbar" style="scrollbar-width: thin; scrollbar-color: #0d9488 #f1f1f1;">
            <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-teal-50 to-emerald-50 sticky top-0 z-10">
                    <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-teal-50 to-emerald-50">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-teal-50 to-emerald-50">Waktu</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-teal-50 to-emerald-50">Ustadz/Ustadzah</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-teal-50 to-emerald-50">Tema</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-teal-50 to-emerald-50">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-teal-50 to-emerald-50">Konfirmasi</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-teal-50 to-emerald-50">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($jadwalsMendatang as $jadwal)
                        <tr class="hover:bg-teal-50/50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-gradient-to-br from-teal-100 to-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="text-sm font-semibold text-gray-900 block">{{ $jadwal->tanggal->format('d M Y') }}</span>
                                        <span class="text-xs text-gray-500">{{ $jadwal->tanggal->format('l') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-50 text-blue-700 text-sm font-medium">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ date('H:i', strtotime($jadwal->waktu)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-teal-400 to-emerald-500 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0 shadow-md">
                                        {{ strtoupper(substr($jadwal->ustadz->nama_lengkap, 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ $jadwal->ustadz->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-700 font-medium">{{ $jadwal->kategori->nama_kategori }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold
                                    {{ $jadwal->status == 'terjadwal' ? 'bg-green-100 text-green-800' : 
                                       ($jadwal->status == 'selesai' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($jadwal->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if(isset($jadwal->konfirmasi_ustadz))
                                    @if($jadwal->konfirmasi_ustadz == 'pending')
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-yellow-100 text-yellow-800">
                                            <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                            </svg>
                                            Pending
                                        </span>
                                    @elseif($jadwal->konfirmasi_ustadz == 'diterima')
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
                                    @endif
                                @else
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 text-gray-600">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('masjid.jadwals.edit', $jadwal) }}" class="p-2 text-teal-600 hover:bg-teal-50 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <button type="button" onclick="openModal('delete-jadwal-dashboard-{{ $jadwal->id }}-confirm-modal', '{{ route('masjid.jadwals.destroy', $jadwal) }}')" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                    <x-confirm-modal 
                                        id="delete-jadwal-dashboard-{{ $jadwal->id }}-confirm-modal"
                                        title="Hapus Jadwal"
                                        message="Apakah Anda yakin ingin menghapus jadwal ini? Tindakan ini tidak dapat dibatalkan." />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full mb-4 shadow-inner">
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <p class="text-gray-600 font-medium text-lg mb-2">Belum ada jadwal</p>
                                <p class="text-gray-500 text-sm mb-4">Mulai dengan membuat jadwal ceramah pertama Anda</p>
                                <a href="{{ route('masjid.jadwals.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 text-white rounded-xl font-medium hover:bg-teal-700 transition-colors text-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Buat Jadwal Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            @if($jadwalsMendatang->count() > 10)
                <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-600">Menampilkan 10 dari {{ $jadwalsMendatang->count() }} jadwal. Scroll untuk melihat lebih banyak.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Riwayat Jadwal Section -->
    @if(isset($jadwalsSudahLewat) && $jadwalsSudahLewat->count() > 0)
    <div class="card-3d overflow-hidden mt-8">
        <div class="px-6 py-5 bg-gradient-to-r from-gray-500 to-gray-600 border-b border-gray-600 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">Riwayat Jadwal</h2>
                    <p class="text-sm text-white/90">Jadwal yang sudah lewat</p>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <div class="max-h-[600px] overflow-y-auto custom-scrollbar" style="scrollbar-width: thin; scrollbar-color: #6b7280 #f1f1f1;">
            <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100 sticky top-0 z-10">
                    <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-50 to-gray-100">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-50 to-gray-100">Waktu</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-50 to-gray-100">Ustadz/Ustadzah</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-50 to-gray-100">Tema</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-50 to-gray-100">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider bg-gradient-to-r from-gray-50 to-gray-100">Konfirmasi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($jadwalsSudahLewat as $jadwal)
                        <tr class="hover:bg-gray-50/50 transition-colors duration-150 opacity-75">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="text-sm font-semibold text-gray-600 block">{{ $jadwal->tanggal->format('d M Y') }}</span>
                                        <span class="text-xs text-gray-400">{{ $jadwal->tanggal->format('l') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ date('H:i', strtotime($jadwal->waktu)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-gray-400 to-gray-500 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0 shadow-md">
                                        {{ strtoupper(substr($jadwal->ustadz->nama_lengkap, 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-600">{{ $jadwal->ustadz->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-600 font-medium">{{ $jadwal->kategori->nama_kategori }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 text-gray-800">
                                    {{ ucfirst($jadwal->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if(isset($jadwal->konfirmasi_ustadz))
                                    @if($jadwal->konfirmasi_ustadz == 'pending')
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-yellow-100 text-yellow-800">
                                            Pending
                                        </span>
                                    @elseif($jadwal->konfirmasi_ustadz == 'diterima')
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-green-100 text-green-800">
                                            Diterima
                                        </span>
                                    @elseif($jadwal->konfirmasi_ustadz == 'ditolak')
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-100 text-red-800">
                                            Ditolak
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 text-gray-600">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            @if($jadwalsSudahLewat->count() > 10)
                <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-600">Menampilkan 10 dari {{ $jadwalsSudahLewat->count() }} jadwal. Scroll untuk melihat lebih banyak.</p>
                </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Quick Links -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
        <a href="{{ route('masjid.ustadzs') }}" class="card-3d p-6 hover:scale-105 transition-transform group">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 bg-gradient-to-br from-teal-400 to-emerald-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform flex-shrink-0">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-900 mb-1">Daftar Ustadz/Ustadzah</h3>
                    <p class="text-sm text-gray-500">Lihat daftar ustadz/ustadzah tersedia →</p>
                </div>
            </div>
        </a>
        
        <a href="{{ route('masjid.public-schedule') }}" class="card-3d p-6 hover:scale-105 transition-transform group">
            <div class="flex items-center gap-5">
                <div class="w-16 h-16 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform flex-shrink-0">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-semibold text-gray-900 mb-1">Jadwal Masjid</h3>
                    <p class="text-sm text-gray-500">Lihat jadwal publik masjid →</p>
                </div>
            </div>
        </a>
    </div>
</div>

@if($masjid && $masjid->latitude && $masjid->longitude)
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
            html: `<div style="background: #0d9488; width: 30px; height: 30px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
                <div style="transform: rotate(45deg); color: white; font-size: 18px; line-height: 30px; text-align: center;">🕌</div>
            </div>`,
            iconSize: [30, 30],
            iconAnchor: [15, 30],
            popupAnchor: [0, -30]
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
