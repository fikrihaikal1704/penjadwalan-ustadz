@extends('layouts.app')

@section('title', 'Daftar Ustadz/Ustadzah')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <!-- Back Button -->
    <x-back-button url="{{ route('masjid.dashboard') }}" text="Kembali ke Dashboard" />
    
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold gradient-text mb-2">Daftar Ustadz/Ustadzah</h1>
        <p class="text-gray-600 arabic-text">قائمة الأساتذة</p>
    </div>
    
    <!-- Search & Filter Form -->
    <div class="card-3d p-6 mb-6">
        <form method="GET" action="{{ route('masjid.ustadzs') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Ustadz/Ustadzah</label>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Nama, spesialisasi, pendidikan..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                </div>
                
                <!-- Action Buttons -->
                <div class="flex items-end gap-3">
                    <button type="submit" class="flex-1 bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 transition-colors font-medium">
                        Cari
                    </button>
                    <a href="{{ route('masjid.ustadzs') }}" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors font-medium text-center">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Ustadz Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($ustadzs as $ustadz)
            <div class="card-3d p-6 hover:scale-105 transition-transform">
                <!-- Profile Header -->
                <div class="flex items-start space-x-4 mb-4">
                    @if($ustadz->foto)
                        <img src="{{ Storage::url($ustadz->foto) }}" alt="Foto" class="h-16 w-16 rounded-2xl object-cover shadow-lg border-2 border-white">
                    @else
                        <div class="h-16 w-16 rounded-2xl bg-gradient-to-br from-teal-400 to-emerald-500 flex items-center justify-center text-white text-2xl font-bold shadow-lg border-2 border-white">
                            {{ substr($ustadz->nama_lengkap, 0, 1) }}
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-bold text-gray-900 mb-1 truncate">{{ $ustadz->nama_lengkap }}</h3>
                        @if($ustadz->spesialisasi_materi)
                            <p class="text-sm text-teal-600 font-medium truncate">{{ $ustadz->spesialisasi_materi }}</p>
                        @endif
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 mt-6">
                    <a href="{{ route('masjid.ustadzs.show', $ustadz->id) }}" 
                       class="flex-1 btn-primary text-white px-4 py-3 rounded-xl font-semibold text-sm shadow-lg transform hover:scale-105 transition-all duration-300 text-center">
                        <span class="flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Lihat Profil</span>
                        </span>
                    </a>
                    
                    <a href="{{ route('public.ustadz.availability', $ustadz->id) }}" 
                       class="flex-1 bg-gradient-to-r from-emerald-500 to-teal-600 text-white px-4 py-3 rounded-xl font-semibold text-sm shadow-lg transform hover:scale-105 transition-all duration-300 text-center border-2 border-emerald-400/30 hover:border-emerald-400/50">
                        <span class="flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            <span>Ketersediaan</span>
                        </span>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full card-3d p-12 text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 rounded-full mb-6">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada ustadz</h3>
                <p class="text-gray-500">Tidak ada ustadz yang terdaftar saat ini</p>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($ustadzs->hasPages())
        <div class="mt-8">
            {{ $ustadzs->links() }}
        </div>
    @endif
</div>
@endsection
