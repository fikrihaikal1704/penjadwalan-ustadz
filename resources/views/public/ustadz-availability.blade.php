@extends('layouts.app')

@section('title', 'Ketersediaan Ustadz/Ustadzah')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <x-back-button url="{{ route('public.schedule') }}" text="Kembali ke Jadwal Publik" />
    
    <div class="card-3d p-6 mb-6">
        <div class="flex items-start space-x-6">
            @if($ustadz->foto)
                <img src="{{ Storage::url($ustadz->foto) }}" alt="Foto" class="h-24 w-24 rounded-full object-cover">
            @else
                <div class="h-24 w-24 rounded-full bg-gray-200 flex items-center justify-center text-2xl text-gray-600">
                    {{ strtoupper(substr($ustadz->nama_lengkap, 0, 1)) }}
                </div>
            @endif
            <div class="flex-1">
                <h1 class="text-2xl font-bold text-gray-900">{{ $ustadz->nama_lengkap }}</h1>
                @if($ustadz->spesialisasi_materi)
                    <p class="text-gray-600 mt-1">Spesialisasi: {{ $ustadz->spesialisasi_materi }}</p>
                @endif
                @if($ustadz->bio)
                    <p class="text-gray-700 mt-2">{{ $ustadz->bio }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold">Ketersediaan</h2>
                @if(isset($availabilitiesTotal) && $availabilitiesTotal > 0)
                    <span class="text-sm text-gray-500">Total: {{ $availabilitiesTotal }}</span>
                @endif
            </div>
            <div id="availabilities-container" class="max-h-96 overflow-y-auto" style="max-height: 400px;">
                @forelse($availabilities as $item)
                    <div class="border-b pb-3 mb-3 availability-item">
                        <p class="font-semibold text-gray-900">{{ $item->tanggal->format('d M Y') }}</p>
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            {{ $item->status == 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                        </span>
                        @if($item->keterangan)
                            <p class="text-sm text-gray-600 mt-1">{{ $item->keterangan }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada data ketersediaan.</p>
                @endforelse
                <div id="availabilities-loading" class="hidden text-center py-4">
                    <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-teal-600"></div>
                    <p class="text-sm text-gray-500 mt-2">Memuat data...</p>
                </div>
            </div>
            @if(isset($hasMoreAvailabilities) && $hasMoreAvailabilities)
                <div class="mt-4 text-center">
                    <button id="load-more-availabilities" 
                            class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors text-sm font-medium">
                        Muat Lebih Banyak ({{ $availabilitiesTotal - 5 }} tersisa)
                    </button>
                </div>
            @endif
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold">Jadwal Terjadwal</h2>
                @if(isset($scheduledTotal) && $scheduledTotal > 0)
                    <span class="text-sm text-gray-500">Total: {{ $scheduledTotal }}</span>
                @endif
            </div>
            <div id="scheduled-jadwals-container" class="max-h-96 overflow-y-auto" style="max-height: 400px;">
                @forelse($scheduled as $jadwal)
                    <div class="border-b pb-3 mb-3 scheduled-item">
                        <p class="font-semibold text-gray-900">{{ $jadwal->tanggal->format('d M Y') }} — {{ date('H:i', strtotime($jadwal->waktu)) }}</p>
                        <p class="text-sm text-gray-700">{{ $jadwal->masjid->nama_masjid }}</p>
                        <p class="text-xs text-gray-600 mt-1">
                            Status Ustadz/Ustadzah:
                            <span class="{{ $jadwal->konfirmasi_ustadz == 'diterima' ? 'text-green-700' : ($jadwal->konfirmasi_ustadz == 'ditolak' ? 'text-red-700' : 'text-yellow-700') }}">
                                {{ ucfirst($jadwal->konfirmasi_ustadz ?? 'pending') }}
                            </span>
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada jadwal terjadwal.</p>
                @endforelse
                <div id="scheduled-jadwals-loading" class="hidden text-center py-4">
                    <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-teal-600"></div>
                    <p class="text-sm text-gray-500 mt-2">Memuat data...</p>
                </div>
            </div>
            @if(isset($hasMoreScheduled) && $hasMoreScheduled)
                <div class="mt-4 text-center">
                    <button id="load-more-scheduled" 
                            class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors text-sm font-medium">
                        Muat Lebih Banyak ({{ $scheduledTotal - 5 }} tersisa)
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Gallery Section -->
    @if($galleries->count() > 0)
    <div class="mt-6">
        <div class="card-3d p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Galeri {{ $ustadz->nama_lengkap }}
            </h2>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($galleries as $gallery)
                    <div class="group relative aspect-square overflow-hidden rounded-lg bg-white border-2 border-gray-200 cursor-pointer hover:shadow-lg transition-all hover:border-teal-400">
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
                        @if($gallery->judul)
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-3">
                                <p class="text-white text-xs font-medium truncate w-full">{{ $gallery->judul }}</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            
            @if(method_exists($galleries, 'hasPages') && $galleries->hasPages())
                <div class="mt-6">
                    {{ $galleries->links() }}
                </div>
            @endif
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ustadzId = {{ $id ?? 0 }};
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    
    // ========== SCHEDULED JADWALS ==========
    @if(isset($hasMoreScheduled) && $hasMoreScheduled)
    (function() {
        let currentPage = 1;
        const perPage = 5;
        const totalItems = {{ $scheduledTotal ?? 0 }};
        let isLoading = false;
        let hasMore = true;
        
        const loadingDiv = document.getElementById('scheduled-jadwals-loading');
        const container = document.getElementById('scheduled-jadwals-container');
        
        function loadMoreScheduled() {
            if (isLoading || !hasMore) return;
            
            isLoading = true;
            loadingDiv.classList.remove('hidden');
            
            fetch(`/ustadz/${ustadzId}/availability/load-more-scheduled?page=${currentPage + 1}&per_page=${perPage}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.jadwals && data.jadwals.length > 0) {
                    data.jadwals.forEach(jadwal => {
                        const item = document.createElement('div');
                        item.className = 'border-b pb-3 mb-3 scheduled-item';
                        item.innerHTML = `
                            <p class="font-semibold text-gray-900">${jadwal.tanggal} — ${jadwal.waktu}</p>
                            <p class="text-sm text-gray-700">${jadwal.masjid_nama}</p>
                            <p class="text-xs text-gray-600 mt-1">
                                Status Ustadz/Ustadzah:
                                <span class="${jadwal.konfirmasi_class}">
                                    ${jadwal.konfirmasi_text}
                                </span>
                            </p>
                        `;
                        container.insertBefore(item, loadingDiv);
                    });
                    
                    currentPage++;
                    const loadedCount = (currentPage * perPage);
                    if (loadedCount >= totalItems || data.jadwals.length < perPage) {
                        hasMore = false;
                        loadingDiv.classList.add('hidden');
                    }
                } else {
                    hasMore = false;
                    loadingDiv.classList.add('hidden');
                }
                isLoading = false;
            })
            .catch(error => {
                console.error('Error loading more scheduled:', error);
                loadingDiv.classList.add('hidden');
                isLoading = false;
            });
        }
        
        if (container) {
            container.addEventListener('scroll', function() {
                const scrollTop = container.scrollTop;
                const scrollHeight = container.scrollHeight;
                const clientHeight = container.clientHeight;
                
                if (scrollHeight - scrollTop - clientHeight < 80 && hasMore && !isLoading) {
                    loadMoreScheduled();
                }
            });
        }
        
        const loadMoreBtn = document.getElementById('load-more-scheduled');
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', loadMoreScheduled);
        }
    })();
    @endif
    
    // ========== AVAILABILITIES ==========
    @if(isset($hasMoreAvailabilities) && $hasMoreAvailabilities)
    (function() {
        let currentPage = 1;
        const perPage = 5;
        const totalItems = {{ $availabilitiesTotal ?? 0 }};
        let isLoading = false;
        let hasMore = true;
        
        const loadingDiv = document.getElementById('availabilities-loading');
        const container = document.getElementById('availabilities-container');
        
        function loadMoreAvailabilities() {
            if (isLoading || !hasMore) return;
            
            isLoading = true;
            loadingDiv.classList.remove('hidden');
            
            fetch(`/ustadz/${ustadzId}/availability/load-more-availabilities?page=${currentPage + 1}&per_page=${perPage}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.availabilities && data.availabilities.length > 0) {
                    data.availabilities.forEach(item => {
                        const div = document.createElement('div');
                        div.className = 'border-b pb-3 mb-3 availability-item';
                        div.innerHTML = `
                            <p class="font-semibold text-gray-900">${item.tanggal}</p>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${item.status_class}">
                                ${item.status_text}
                            </span>
                            ${item.keterangan ? `<p class="text-sm text-gray-600 mt-1">${item.keterangan}</p>` : ''}
                        `;
                        container.insertBefore(div, loadingDiv);
                    });
                    
                    currentPage++;
                    const loadedCount = (currentPage * perPage);
                    if (loadedCount >= totalItems || data.availabilities.length < perPage) {
                        hasMore = false;
                        loadingDiv.classList.add('hidden');
                    }
                } else {
                    hasMore = false;
                    loadingDiv.classList.add('hidden');
                }
                isLoading = false;
            })
            .catch(error => {
                console.error('Error loading more availabilities:', error);
                loadingDiv.classList.add('hidden');
                isLoading = false;
            });
        }
        
        if (container) {
            container.addEventListener('scroll', function() {
                const scrollTop = container.scrollTop;
                const scrollHeight = container.scrollHeight;
                const clientHeight = container.clientHeight;
                
                if (scrollHeight - scrollTop - clientHeight < 80 && hasMore && !isLoading) {
                    loadMoreAvailabilities();
                }
            });
        }
        
        const loadMoreBtn = document.getElementById('load-more-availabilities');
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', loadMoreAvailabilities);
        }
    })();
    @endif
});
</script>
@endsection

