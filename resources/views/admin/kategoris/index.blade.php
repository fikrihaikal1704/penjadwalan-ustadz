@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl sm:text-4xl font-bold gradient-text mb-2">Kelola Kategori Tema</h1>
            <p class="text-gray-600 text-sm">Atur kategori tema untuk ceramah</p>
        </div>
        <a href="{{ route('admin.kategoris.create') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-medium text-sm flex items-center gap-2 hover:shadow-lg transition-shadow whitespace-nowrap">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Kategori</span>
        </a>
    </div>

    <!-- Search -->
    <form action="{{ route('admin.kategoris.index') }}" method="GET" class="mb-6 bg-white rounded-xl shadow p-4 flex flex-col sm:flex-row gap-3 sm:items-center">
        <div class="flex-1">
            <label for="search" class="block text-sm font-semibold text-gray-700 mb-1">Cari Kategori</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori..."
                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all">
        </div>
        <div class="flex gap-2 sm:self-end">
            <button type="submit" class="px-5 py-3 bg-teal-600 text-white rounded-lg font-semibold hover:bg-teal-700 transition-colors">Cari</button>
            <a href="{{ route('admin.kategoris.index') }}" class="px-5 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-colors">Reset</a>
        </div>
    </form>

    <div class="card-3d overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-teal-500 to-emerald-600">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Nama Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Deskripsi</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($kategoris as $kategori)
                        <tr class="hover:bg-teal-50/50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-teal-100 to-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">{{ $kategori->nama_kategori }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-gray-600">{{ $kategori->deskripsi ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($kategori->status === 'aktif')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                        <svg class="w-2 h-2 mr-1.5 fill-green-500" viewBox="0 0 8 8"><circle cx="4" cy="4" r="4"/></svg>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                        <svg class="w-2 h-2 mr-1.5 fill-red-500" viewBox="0 0 8 8"><circle cx="4" cy="4" r="4"/></svg>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.kategoris.edit', $kategori) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <button type="button" class="delete-btn p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            data-kategori-id="{{ $kategori->id }}"
                                            data-kategori-nama="{{ $kategori->nama_kategori }}"
                                            data-delete-url="{{ route('admin.kategoris.destroy', $kategori) }}"
                                            title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full mb-4 shadow-inner">
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </div>
                                <p class="text-gray-600 font-medium text-lg mb-2">Belum ada kategori</p>
                                <p class="text-gray-500 text-sm mb-4">Mulai dengan membuat kategori tema ceramah</p>
                                <a href="{{ route('admin.kategoris.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 text-white rounded-xl font-medium hover:bg-teal-700 transition-colors text-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Tambah Kategori
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($kategoris, 'hasPages') && $kategoris->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $kategoris->links() }}
            </div>
        @endif
    </div>
</div>

<!-- GLOBAL DELETE CONFIRMATION MODAL (Single Instance) -->
<div id="deleteConfirmModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4 transition-opacity duration-200">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 sm:p-8 transform transition-all duration-200">
        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full">
            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 text-center mb-2">Hapus Kategori</h3>
        <p class="text-gray-600 text-center mb-2" id="modalMessage">Apakah Anda yakin ingin menghapus kategori ini?</p>
        <p class="text-sm text-gray-500 text-center mb-6">Semua jadwal yang menggunakan kategori ini akan terpengaruh.</p>
        <div class="flex gap-4">
            <button type="button" id="cancelBtn" class="flex-1 px-4 py-3 border border-gray-300 rounded-xl font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </button>
            <form id="deleteForm" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-4 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-medium transition-colors">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteConfirmModal = document.getElementById('deleteConfirmModal');
    const cancelBtn = document.getElementById('cancelBtn');
    const deleteForm = document.getElementById('deleteForm');
    const deleteButtons = document.querySelectorAll('.delete-btn');

    // Open modal when delete button is clicked
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const kategoriNama = this.getAttribute('data-kategori-nama');
            const deleteUrl = this.getAttribute('data-delete-url');

            // Update modal content dynamically
            document.getElementById('modalMessage').textContent = `Apakah Anda yakin ingin menghapus kategori "${kategoriNama}"?`;

            // Update form action
            deleteForm.setAttribute('action', deleteUrl);

            // Show modal with animation
            deleteConfirmModal.classList.remove('hidden');
            deleteConfirmModal.offsetHeight; // Trigger reflow for animation
        });
    });

    // Close modal when cancel is clicked
    cancelBtn.addEventListener('click', function() {
        closeDeleteModal();
    });

    // Close modal when clicking outside (on backdrop)
    deleteConfirmModal.addEventListener('click', function(e) {
        if (e.target === deleteConfirmModal) {
            closeDeleteModal();
        }
    });

    // Close modal when ESC key is pressed
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !deleteConfirmModal.classList.contains('hidden')) {
            closeDeleteModal();
        }
    });

    // Close modal function
    function closeDeleteModal() {
        deleteConfirmModal.classList.add('hidden');
    }
});
</script>
@endsection


