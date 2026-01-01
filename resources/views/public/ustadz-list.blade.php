@extends('layouts.app')

@section('title', 'Daftar Ustadz/Ustadzah')

@section('content')
<div class="px-4 py-8 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-12">
        <h1 class="text-4xl sm:text-5xl font-bold gradient-text mb-4">Daftar Ustadz/Ustadzah</h1>
        <p class="text-gray-600 text-lg">Temukan dan lihat profil semua ustadz/ustadzah yang terdaftar di sistem kami</p>
    </div>

    @if($ustadzs->count() > 0)
        <!-- Grid Ustadz -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($ustadzs as $ustadz)
                <a href="{{ route('public.ustadz.show', $ustadz->id) }}" class="group">
                    <div class="card-3d overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 h-full">
                        <!-- Image -->
                        <div class="relative h-48 bg-gradient-to-br from-emerald-100 to-teal-100 overflow-hidden">
                            @if($ustadz->foto)
                                <img src="{{ asset('storage/' . $ustadz->foto) }}" alt="{{ $ustadz->nama_ustadz }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-20 h-20 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-teal-600 transition-colors">
                                {{ $ustadz->nama_ustadz }}
                            </h3>

                            <!-- Spesialisasi -->
                            @if($ustadz->spesialisasi)
                                <p class="text-sm text-teal-700 font-medium mb-3">{{ $ustadz->spesialisasi }}</p>
                            @endif

                            <!-- Bio -->
                            @if($ustadz->bio)
                                <p class="text-sm text-gray-600 line-clamp-2 mb-4">{{ $ustadz->bio }}</p>
                            @endif

                            <!-- Contact -->
                            @if($ustadz->user && $ustadz->user->email)
                                <div class="flex items-center space-x-2 text-sm text-gray-600 mb-4">
                                    <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="truncate">{{ $ustadz->user->email }}</span>
                                </div>
                            @endif

                            <!-- Button -->
                            <button class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white py-2 rounded-lg font-semibold text-sm transition-all duration-200 shadow-md hover:shadow-lg">
                                Lihat Detail →
                            </button>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($ustadzs->hasPages())
            <div class="mt-8">
                {{ $ustadzs->links() }}
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-emerald-100 rounded-full mb-4">
                <svg class="w-12 h-12 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Ustadz</h3>
            <p class="text-gray-600 mb-6">Ustadz/Ustadzah akan muncul di sini setelah terdaftar di sistem</p>
        </div>
    @endif
</div>
@endsection
