@extends('layouts.app')

@section('title', 'Kelola Galeri')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <x-back-button url="{{ route('masjid.dashboard') }}" text="Kembali ke Dashboard" />
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 mt-4">
        <div>
            <h1 class="text-4xl font-bold gradient-text">Kelola Galeri</h1>
            <p class="text-gray-600 text-sm mt-1">Upload dan kelola foto galeri masjid Anda</p>
        </div>
    </div>

    <!-- Upload Form -->
    <div class="card-3d p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Tambah Foto ke Galeri</h2>
        <form action="{{ route('masjid.gallery.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="masjid">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="gambar" class="block text-sm font-medium text-gray-700 mb-2">
                        Foto <span class="text-red-500">*</span>
                    </label>
                    <input type="file" 
                           id="gambar" 
                           name="gambar" 
                           accept="image/*"
                           required
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                    @error('gambar')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Maksimal 5MB. Format: JPG, PNG, GIF</p>
                </div>
                
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">
                        Judul (Opsional)
                    </label>
                    <input type="text" 
                           id="judul" 
                           name="judul" 
                           value="{{ old('judul') }}"
                           placeholder="Judul foto"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                    @error('judul')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi (Opsional)
                    </label>
                    <textarea id="deskripsi" 
                              name="deskripsi" 
                              rows="3"
                              placeholder="Deskripsi foto"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mt-6">
                <button type="submit" class="btn-primary text-white px-6 py-3 rounded-xl font-medium">
                    Upload Foto
                </button>
            </div>
        </form>
    </div>

    <!-- Gallery Grid -->
    <div class="card-3d p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">Daftar Foto Galeri</h2>
        
        @if($galleries->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($galleries as $gallery)
                    <div class="group relative bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-shadow">
                        <div class="aspect-square overflow-hidden bg-white border-2 border-gray-200">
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
                        </div>
                        <div class="p-4">
                            @if($gallery->judul)
                                <h3 class="font-semibold text-gray-900 mb-1 truncate">{{ $gallery->judul }}</h3>
                            @endif
                            @if($gallery->deskripsi)
                                <p class="text-sm text-gray-600 line-clamp-2 mb-3">{{ $gallery->deskripsi }}</p>
                            @endif
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">{{ $gallery->created_at->format('d M Y') }}</span>
                                <button type="button" 
                                        onclick="openModal('delete-gallery-{{ $gallery->id }}-confirm-modal', '{{ route('masjid.gallery.destroy', $gallery->id) }}')" 
                                        class="text-red-600 hover:text-red-800 font-medium text-sm">
                                    Hapus
                                </button>
                                <x-confirm-modal 
                                    id="delete-gallery-{{ $gallery->id }}-confirm-modal"
                                    title="Hapus Foto"
                                    message="Apakah Anda yakin ingin menghapus foto ini dari galeri?" />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-6">
                {{ $galleries->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-gray-500 text-base">Belum ada foto di galeri</p>
                <p class="text-gray-400 text-sm mt-1">Upload foto pertama masjid Anda di form di atas</p>
            </div>
        @endif
    </div>
</div>
@endsection

