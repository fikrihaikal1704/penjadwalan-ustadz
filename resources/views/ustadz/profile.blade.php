@extends('layouts.app')

@section('title', 'Profil Ustadz')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Profil Ustadz</h1>
    
    <div class="bg-white shadow rounded-lg p-6">
        <form action="{{ route('ustadz.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nama_lengkap" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" required
                           value="{{ old('nama_lengkap', $ustadz->nama_lengkap ?? '') }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label for="telepon" class="block text-sm font-medium text-gray-700">Telepon</label>
                    <input type="text" name="telepon" id="telepon"
                           value="{{ old('telepon', $ustadz->telepon ?? '') }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div class="md:col-span-2">
                    <label for="bio" class="block text-sm font-medium text-gray-700">Biografi</label>
                    <textarea name="bio" id="bio" rows="3"
                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('bio', $ustadz->bio ?? '') }}</textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label for="pendidikan" class="block text-sm font-medium text-gray-700">Pendidikan</label>
                    <textarea name="pendidikan" id="pendidikan" rows="2"
                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('pendidikan', $ustadz->pendidikan ?? '') }}</textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label for="spesialisasi_materi" class="block text-sm font-medium text-gray-700">Spesialisasi Materi</label>
                    <textarea name="spesialisasi_materi" id="spesialisasi_materi" rows="2"
                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('spesialisasi_materi', $ustadz->spesialisasi_materi ?? '') }}</textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label for="foto" class="block text-sm font-medium text-gray-700">Foto</label>
                    <input type="file" name="foto" id="foto" accept="image/*"
                           class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    @if($ustadz && $ustadz->foto)
                        <img src="{{ Storage::url($ustadz->foto) }}" alt="Foto Ustadz" class="mt-2 h-32 w-32 object-cover rounded">
                    @endif
                </div>
            </div>
            
            <div class="mt-6">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection


