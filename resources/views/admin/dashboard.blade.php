@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold gradient-text mb-2">Dashboard Admin</h1>
        <p class="text-gray-600 arabic-text">لوحة تحكم المشرف</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="card-3d p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-teal-400 to-emerald-500 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
            </div>
            <div class="text-sm font-medium text-gray-500 mb-1">Total Masjid</div>
            <div class="text-3xl font-bold text-gray-900">{{ $stats['total_masjid'] }}</div>
        </div>

        <div class="card-3d p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
            <div class="text-sm font-medium text-gray-500 mb-1">Total Ustadz/Ustadzah</div>
            <div class="text-3xl font-bold text-gray-900">{{ $stats['total_ustadz'] }}</div>
        </div>

        <div class="card-3d p-6 bg-gradient-to-br from-yellow-50 to-amber-50 border-yellow-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-yellow-400 to-amber-500 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="text-sm font-medium text-yellow-700 mb-1">Menunggu Verifikasi</div>
            <div class="text-3xl font-bold text-yellow-800">{{ $stats['pending_verification'] }}</div>
        </div>

        <div class="card-3d p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-teal-500 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <div class="text-sm font-medium text-gray-500 mb-1">Total Jadwal</div>
            <div class="text-3xl font-bold text-gray-900">{{ $stats['total_jadwal'] }}</div>
        </div>
    </div>

    <!-- Pending Users -->
    <div class="card-3d p-6 mb-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-1">Akun Menunggu Verifikasi</h2>
                <p class="text-sm text-gray-500">Verifikasi akun Masjid dan Ustadz/Ustadzah baru</p>
            </div>
        </div>

        @if($pendingUsers->count() > 0)
            <div class="overflow-x-auto -mx-6">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-linear-to-r from-teal-500 to-emerald-600">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($pendingUsers as $user)
                            <tr class="hover:bg-teal-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 bg-linear-to-br from-teal-400 to-emerald-500 rounded-full flex items-center justify-center text-white font-bold shadow-lg text-lg">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="text-sm font-semibold text-gray-900 block">{{ $user->name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-700">{{ $user->email }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $user->role === 'masjid' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                        {{ $user->role === 'masjid' ? 'Masjid' : 'Ustadz/Ustadzah' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-2">
                                        <form action="{{ route('admin.users.verify', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Verifikasi
                                            </button>
                                        </form>
                                        <button type="button" onclick="openModal('reject-user-dashboard-{{ $user->id }}-confirm-modal', '{{ route('admin.users.reject', $user->id) }}')" class="inline-flex items-center px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Tolak
                                        </button>
                                        <x-confirm-modal
                                            id="reject-user-dashboard-{{ $user->id }}-confirm-modal"
                                            title="Tolak Akun"
                                            message="Apakah Anda yakin ingin menolak akun ini? Akun akan dihapus dan tidak dapat dikembalikan."
                                            confirmText="Ya, Tolak Akun" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if(method_exists($pendingUsers, 'hasPages') && $pendingUsers->hasPages())
                <div class="mt-6 px-6">
                    {{ $pendingUsers->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-12">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-4 shadow-lg">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-gray-600 font-medium text-lg">Tidak ada akun yang menunggu verifikasi</p>
                <p class="text-gray-500 text-sm mt-1">Semua akun telah diverifikasi</p>
            </div>
        @endif
    </div>

    <!-- Quick Links -->
    <!-- Row 1: Pengguna & Jadwal -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
        <a href="{{ route('admin.users') }}" class="card-3d p-6 hover:scale-105 transition-transform text-center group">
            <div class="w-16 h-16 bg-gradient-to-br from-teal-400 to-emerald-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Semua Pengguna</h3>
            <p class="text-sm text-gray-500">Lihat semua akun →</p>
        </a>

        <a href="{{ route('admin.jadwals') }}" class="card-3d p-6 hover:scale-105 transition-transform text-center group">
            <div class="w-16 h-16 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Semua Jadwal</h3>
            <p class="text-sm text-gray-500">Lihat semua jadwal →</p>
        </a>
    </div>

    <!-- Row 2: Masjid & Ustadz -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
        <a href="{{ route('admin.masjids.index') }}" class="card-3d p-6 hover:scale-105 transition-transform text-center group">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-cyan-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Kelola Masjid</h3>
            <p class="text-sm text-gray-500">CRUD Masjid →</p>
        </a>

        <a href="{{ route('admin.ustadzs.index') }}" class="card-3d p-6 hover:scale-105 transition-transform text-center group">
            <div class="w-16 h-16 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7m5-10.5v4.25a2 2 0 01-1.106 1.789l-3.788 1.894a2 2 0 01-1.212 0l-3.788-1.894A2 2 0 016 14.75V10.5"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Kelola Ustadz</h3>
            <p class="text-sm text-gray-500">CRUD Ustadz →</p>
        </a>
    </div>

    <!-- Row 3: Kategori (Full Width) -->
    <div class="grid grid-cols-1 gap-4">
        <a href="{{ route('admin.kategoris.index') }}" class="card-3d p-6 hover:scale-105 transition-transform text-center group">
            <div class="w-16 h-16 bg-gradient-to-br from-cyan-400 to-teal-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-gray-900 mb-2">Kelola Kategori</h3>
            <p class="text-sm text-gray-500">Kelola tema ceramah →</p>
        </a>
    </div>
</div>
@endsection
