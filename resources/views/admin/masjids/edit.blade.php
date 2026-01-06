@extends('layouts.app')

@section('title', 'Edit Masjid')

@section('content')
<!-- Validation Error Modal -->
<x-validation-error-modal />

<div class="min-h-screen bg-gradient-to-br from-teal-50 via-emerald-50 to-teal-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold gradient-text mb-2">Edit Masjid</h1>
            <p class="text-gray-600">{{ $masjid->nama_masjid }}</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form action="{{ route('admin.masjids.update', $masjid) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Akun Login -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Login <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', optional($masjid->user)->email) }}"
                               class="w-full px-4 py-3 border-2 @error('email') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                               placeholder="email@domain.com" required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Password Login (opsional)
                        </label>
                        <input type="password" id="password" name="password"
                               class="w-full px-4 py-3 border-2 @error('password') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                               placeholder="Isi jika ingin ganti password">
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            Konfirmasi Password (opsional)
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                               placeholder="Ulangi password jika diganti">
                    </div>
                    <div class="hidden sm:block"></div>
                </div>

                <!-- Nama Masjid -->
                <div>
                    <label for="nama_masjid" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Masjid <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_masjid" name="nama_masjid" value="{{ old('nama_masjid', $masjid->nama_masjid) }}"
                           class="w-full px-4 py-3 border-2 @error('nama_masjid') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                           placeholder="Masukkan nama masjid" required>
                    @error('nama_masjid')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">
                        Alamat <span class="text-red-500">*</span>
                    </label>
                    <textarea id="alamat" name="alamat" rows="3"
                              class="w-full px-4 py-3 border-2 @error('alamat') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                              placeholder="Masukkan alamat lengkap masjid" required>{{ old('alamat', $masjid->alamat) }}</textarea>
                    @error('alamat')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kota & Provinsi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="kota" class="block text-sm font-semibold text-gray-700 mb-2">
                            Kota <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="kota" name="kota" value="{{ old('kota', $masjid->kota) }}"
                               class="w-full px-4 py-3 border-2 @error('kota') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                               placeholder="Nama kota" required>
                        @error('kota')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="provinsi" class="block text-sm font-semibold text-gray-700 mb-2">
                            Provinsi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="provinsi" name="provinsi" value="{{ old('provinsi', $masjid->provinsi) }}"
                               class="w-full px-4 py-3 border-2 @error('provinsi') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                               placeholder="Nama provinsi" required>
                        @error('provinsi')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Telepon & Foto -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="telepon" class="block text-sm font-semibold text-gray-700 mb-2">
                            Telepon
                        </label>
                        <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $masjid->telepon) }}"
                               class="w-full px-4 py-3 border-2 @error('telepon') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                               placeholder="Nomor telepon (opsional)">
                        @error('telepon')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="foto" class="block text-sm font-semibold text-gray-700 mb-2">
                            Foto
                        </label>
                        <input type="file" id="foto" name="foto" accept="image/*"
                               class="w-full px-4 py-3 border-2 @error('foto') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                               placeholder="Pilih foto (opsional)">
                        @if ($masjid->foto)
                            <p class="text-sm text-gray-600 mt-2">Foto saat ini ada. Pilih file baru untuk menggantinya.</p>
                        @endif
                        @error('foto')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                              class="w-full px-4 py-3 border-2 @error('deskripsi') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                              placeholder="Deskripsi masjid (opsional)">{{ old('deskripsi', $masjid->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Koordinat -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="latitude" class="block text-sm font-semibold text-gray-700 mb-2">
                            Latitude
                        </label>
                        <input type="number" id="latitude" name="latitude" step="0.00000001" value="{{ old('latitude', $masjid->latitude) }}"
                               class="w-full px-4 py-3 border-2 @error('latitude') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                               placeholder="-6.200000 (opsional)">
                        @error('latitude')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="longitude" class="block text-sm font-semibold text-gray-700 mb-2">
                            Longitude
                        </label>
                        <input type="number" id="longitude" name="longitude" step="0.00000001" value="{{ old('longitude', $masjid->longitude) }}"
                               class="w-full px-4 py-3 border-2 @error('longitude') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                               placeholder="106.816666 (opsional)">
                        @error('longitude')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="{{ route('admin.masjids.index') }}" class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="btn-primary px-6 py-3 rounded-lg font-semibold text-white shadow-lg hover:shadow-xl transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
