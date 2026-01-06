@extends('layouts.app')

@section('title', 'Edit Ustadz')

@section('content')
<!-- Validation Error Modal -->
<x-validation-error-modal />

<div class="min-h-screen bg-gradient-to-br from-teal-50 via-emerald-50 to-teal-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold gradient-text mb-2">Edit Ustadz</h1>
            <p class="text-gray-600">{{ $ustadz->nama_lengkap }}</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <form action="{{ route('admin.ustadzs.update', $ustadz) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Akun Login -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Login <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', optional($ustadz->user)->email) }}"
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

                <!-- Nama Lengkap -->
                <div>
                    <label for="nama_lengkap" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $ustadz->nama_lengkap) }}"
                           class="w-full px-4 py-3 border-2 @error('nama_lengkap') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                           placeholder="Masukkan nama lengkap ustadz" required>
                    @error('nama_lengkap')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bio & Pendidikan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="bio" class="block text-sm font-semibold text-gray-700 mb-2">
                            Biografi
                        </label>
                        <textarea id="bio" name="bio" rows="3"
                                  class="w-full px-4 py-3 border-2 @error('bio') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                                  placeholder="Biografi ustadz (opsional)">{{ old('bio', $ustadz->bio) }}</textarea>
                        @error('bio')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="pendidikan" class="block text-sm font-semibold text-gray-700 mb-2">
                            Pendidikan
                        </label>
                        <textarea id="pendidikan" name="pendidikan" rows="3"
                                  class="w-full px-4 py-3 border-2 @error('pendidikan') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                                  placeholder="Riwayat pendidikan (opsional)">{{ old('pendidikan', $ustadz->pendidikan) }}</textarea>
                        @error('pendidikan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Spesialisasi Materi -->
                <div>
                    <label for="spesialisasi_materi" class="block text-sm font-semibold text-gray-700 mb-2">
                        Spesialisasi Materi
                    </label>
                    <textarea id="spesialisasi_materi" name="spesialisasi_materi" rows="3"
                              class="w-full px-4 py-3 border-2 @error('spesialisasi_materi') border-red-500 @else border-gray-200 @enderror rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all"
                              placeholder="Spesialisasi materi yang diajarkan (opsional)">{{ old('spesialisasi_materi', $ustadz->spesialisasi_materi) }}</textarea>
                    @error('spesialisasi_materi')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Telepon & Foto -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="telepon" class="block text-sm font-semibold text-gray-700 mb-2">
                            Telepon
                        </label>
                        <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $ustadz->telepon) }}"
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
                        @if ($ustadz->foto)
                            <p class="text-sm text-gray-600 mt-2">Foto saat ini ada. Pilih file baru untuk menggantinya.</p>
                        @endif
                        @error('foto')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="{{ route('admin.ustadzs.index') }}" class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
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
