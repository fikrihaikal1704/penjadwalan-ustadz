@extends('layouts.app')

@section('title', 'Daftar Jadwal')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Daftar Semua Jadwal</h1>

    <div class="card-3d overflow-hidden">
        <div class="overflow-x-auto">
            <div class="max-h-[600px] overflow-y-auto custom-scrollbar" style="scrollbar-width: thin; scrollbar-color: #0d9488 #f1f1f1;">
            <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-teal-500 to-emerald-600 sticky top-0 z-10">
                    <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider bg-gradient-to-r from-teal-500 to-emerald-600">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider bg-gradient-to-r from-teal-500 to-emerald-600">Waktu</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider bg-gradient-to-r from-teal-500 to-emerald-600">Masjid</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider bg-gradient-to-r from-teal-500 to-emerald-600">Ustadz/Ustadzah</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider bg-gradient-to-r from-teal-500 to-emerald-600">Tema</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider bg-gradient-to-r from-teal-500 to-emerald-600">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider bg-gradient-to-r from-teal-500 to-emerald-600">Konfirmasi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($jadwals as $jadwal)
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
                                    <div class="w-9 h-9 bg-gradient-to-br from-blue-100 to-blue-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ $jadwal->masjid->nama_masjid }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-gradient-to-br from-teal-400 to-emerald-500 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0 shadow-md">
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
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold
                                    {{ $jadwal->konfirmasi_ustadz == 'diterima' ? 'bg-green-100 text-green-800' :
                                       ($jadwal->konfirmasi_ustadz == 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    @if($jadwal->konfirmasi_ustadz == 'diterima')
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    @elseif($jadwal->konfirmasi_ustadz == 'ditolak')
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                    {{ ucfirst($jadwal->konfirmasi_ustadz ?? 'pending') }}
                                </span>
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
                                <p class="text-gray-500 text-sm">Tidak ada jadwal ceramah yang tercatat</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
            @if(method_exists($jadwals, 'total') && $jadwals->total() > 10)
                <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-600">Menampilkan {{ $jadwals->count() }} dari {{ $jadwals->total() }} jadwal. Scroll untuk melihat lebih banyak.</p>
                </div>
            @elseif(!method_exists($jadwals, 'total') && $jadwals->count() > 10)
                <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-center">
                    <p class="text-sm text-gray-600">Menampilkan 10 dari {{ $jadwals->count() }} jadwal. Scroll untuk melihat lebih banyak.</p>
            </div>
        @endif
        </div>
    </div>
</div>
@endsection

