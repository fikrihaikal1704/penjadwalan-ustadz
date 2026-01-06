@extends('layouts.app')

@section('title', 'Manajemen Masjid')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-teal-50 via-emerald-50 to-teal-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h1 class="text-3xl font-bold gradient-text mb-2">Manajemen Masjid</h1>
                    <p class="text-gray-600">Kelola data masjid dalam sistem</p>
                </div>
                <a href="{{ route('admin.masjids.create') }}" class="btn-primary px-6 py-3 rounded-lg font-semibold inline-flex items-center space-x-2 shadow-lg hover:shadow-xl transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Masjid</span>
                </a>
            </div>
        </div>

        <!-- Alert Messages -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
                <h3 class="text-red-800 font-semibold mb-2">Terjadi Kesalahan</h3>
                <ul class="text-red-700 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg flex items-center justify-between">
                <div>
                    <h3 class="text-green-800 font-semibold">Berhasil</h3>
                    <p class="text-green-700 text-sm">{{ session('success') }}</p>
                </div>
                <button type="button" class="text-green-500 hover:text-green-700" onclick="this.parentElement.style.display='none';">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        @endif

        <!-- Search -->
        <form action="{{ route('admin.masjids.index') }}" method="GET" class="mb-6 bg-white rounded-xl shadow p-4 flex flex-col sm:flex-row gap-3 sm:items-center">
            <div class="flex-1">
                <label for="search" class="block text-sm font-semibold text-gray-700 mb-1">Cari Masjid</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari nama masjid..."
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all">
            </div>
            <div class="flex gap-2 sm:self-end">
                <button type="submit" class="px-5 py-3 bg-teal-600 text-white rounded-lg font-semibold hover:bg-teal-700 transition-colors">Cari</button>
                <a href="{{ route('admin.masjids.index') }}" class="px-5 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">Reset</a>
            </div>
        </form>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-teal-600 to-emerald-600 text-white">
                            <th class="px-6 py-4 text-left text-sm font-semibold">No</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Nama Masjid</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Alamat</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Kota</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold">Telepon</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($masjids as $masjid)
                            <tr class="hover:bg-teal-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{ ($masjids->currentPage() - 1) * $masjids->perPage() + $loop->iteration }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $masjid->nama_masjid }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($masjid->alamat, 30) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $masjid->kota }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $masjid->telepon ?? '-' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('admin.masjids.edit', $masjid) }}" class="inline-flex items-center px-3 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors text-sm font-medium">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.masjids.destroy', $masjid) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus masjid ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors text-sm font-medium">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                        </svg>
                                        <p class="text-lg font-medium">Tidak ada data masjid</p>
                                        <p class="text-sm mt-1">Mulai tambahkan masjid baru</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($masjids->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    {{ $masjids->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
