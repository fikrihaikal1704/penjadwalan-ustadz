@extends('layouts.app')

@section('title', 'Edit Jadwal')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <x-back-button url="{{ route('masjid.jadwals.index') }}" text="Kembali ke Daftar Jadwal" />
    
    <h1 class="text-4xl font-bold gradient-text mb-6">Edit Jadwal Ceramah</h1>
    
    <div class="bg-white shadow rounded-lg p-6">
        <form action="{{ route('masjid.jadwals.update', $jadwal) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="ustadz_id" class="block text-sm font-medium text-gray-700">Ustadz</label>
                    <select name="ustadz_id" id="ustadz_id" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @foreach($ustadzs as $ustadz)
                            <option value="{{ $ustadz->id }}" {{ old('ustadz_id', $jadwal->ustadz_id) == $ustadz->id ? 'selected' : '' }}>
                                {{ $ustadz->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="kategori_id" class="block text-sm font-medium text-gray-700">Tema/Kategori</label>
                    <select name="kategori_id" id="kategori_id" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $jadwal->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" required
                           value="{{ old('tanggal', $jadwal->tanggal->format('Y-m-d')) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label for="waktu" class="block text-sm font-medium text-gray-700">Waktu</label>
                    <input type="time" name="waktu" id="waktu" required
                           value="{{ old('waktu', date('H:i', strtotime($jadwal->waktu))) }}"
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" id="status" required
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="terjadwal" {{ old('status', $jadwal->status) == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="selesai" {{ old('status', $jadwal->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ old('status', $jadwal->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Konfirmasi Ustadz</label>
                    <div class="mt-1 text-sm text-gray-700">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            {{ $jadwal->konfirmasi_ustadz == 'diterima' ? 'bg-green-100 text-green-800' : 
                               ($jadwal->konfirmasi_ustadz == 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucfirst($jadwal->konfirmasi_ustadz ?? 'pending') }}
                        </span>
                    </div>
                </div>
                
                <div class="md:col-span-2">
                    <label for="catatan" class="block text-sm font-medium text-gray-700">Catatan</label>
                    <textarea name="catatan" id="catatan" rows="3"
                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('catatan', $jadwal->catatan) }}</textarea>
                </div>
            </div>
            
            <div class="mt-6 flex space-x-4">
                <button type="submit" id="submit-btn" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Update Jadwal
                </button>
                <a href="{{ route('masjid.jadwals.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Jadwal di Luar Ketersediaan -->
<div id="confirm-outside-availability-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 sm:p-8">
        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-yellow-100 rounded-full">
            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 text-center mb-2">Konfirmasi Jadwal</h3>
        <p class="text-gray-600 text-center mb-2" id="confirm-message">Ustadz tidak tersedia pada tanggal ini. Yakin ingin mengatur jadwal di luar jadwal tersedia ustadz?</p>
        <p class="text-sm text-gray-500 text-center mb-6">Jadwal akan tetap dibuat, namun perlu konfirmasi dari ustadz terlebih dahulu.</p>
        <div class="flex gap-4">
            <button type="button" onclick="closeConfirmModal()" class="flex-1 px-4 py-3 border border-gray-300 rounded-xl font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </button>
            <button type="button" onclick="confirmSubmit()" class="flex-1 px-4 py-3 bg-yellow-600 hover:bg-yellow-700 text-white rounded-xl font-medium transition-colors">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const ustadzSelect = document.getElementById('ustadz_id');
    const tanggalInput = document.getElementById('tanggal');
    const submitBtn = document.getElementById('submit-btn');
    let isConfirmed = false;
    let availabilityCheck = null;
    const originalUstadzId = '{{ $jadwal->ustadz_id }}';
    const originalTanggal = '{{ $jadwal->tanggal->format("Y-m-d") }}';

    // Function to check availability
    async function checkAvailability() {
        const ustadzId = ustadzSelect.value;
        const tanggal = tanggalInput.value;

        if (!ustadzId || !tanggal) {
            return;
        }

        // Skip check if ustadz and tanggal haven't changed
        if (ustadzId === originalUstadzId && tanggal === originalTanggal) {
            return { available: true, skip: true };
        }

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const response = await fetch('{{ route("masjid.jadwals.check-availability") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    ustadz_id: ustadzId,
                    tanggal: tanggal
                })
            });

            const data = await response.json();
            availabilityCheck = data;
            return data;
        } catch (error) {
            console.error('Error checking availability:', error);
            return null;
        }
    }

    // Show warning message if date is not available
    async function showAvailabilityWarning() {
        const data = await checkAvailability();
        if (data && data.skip) {
            // Remove warning if using original values
            const warningDiv = document.getElementById('availability-warning');
            if (warningDiv) {
                warningDiv.remove();
            }
            return;
        }
        if (data && !data.available) {
            // Show warning message below tanggal input
            let warningDiv = document.getElementById('availability-warning');
            if (!warningDiv) {
                warningDiv = document.createElement('div');
                warningDiv.id = 'availability-warning';
                warningDiv.className = 'mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-lg';
                tanggalInput.parentElement.appendChild(warningDiv);
            }
            warningDiv.innerHTML = `
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <p class="text-sm text-yellow-800">${data.message}</p>
                </div>
            `;
        } else {
            // Remove warning if available
            const warningDiv = document.getElementById('availability-warning');
            if (warningDiv) {
                warningDiv.remove();
            }
        }
    }

    // Check availability when ustadz or tanggal changes
    [ustadzSelect, tanggalInput].forEach(element => {
        element.addEventListener('change', function() {
            isConfirmed = false;
            showAvailabilityWarning();
        });
    });

    // Handle form submit
    form.addEventListener('submit', async function(e) {
        // If already confirmed, proceed
        if (isConfirmed) {
            return true;
        }

        // Check availability first
        e.preventDefault();
        const data = await checkAvailability();

        // Skip confirmation if using original values
        if (data && data.skip) {
            form.submit();
            return;
        }

        if (data && !data.available) {
            // Show confirmation modal
            document.getElementById('confirm-outside-availability-modal').classList.remove('hidden');
        } else {
            // If available, submit directly
            form.submit();
        }
    });

    // Confirm and submit
    window.confirmSubmit = function() {
        isConfirmed = true;
        closeConfirmModal();
        form.submit();
    };

    // Close modal
    window.closeConfirmModal = function() {
        document.getElementById('confirm-outside-availability-modal').classList.add('hidden');
    };

    // Close modal when clicking outside
    document.getElementById('confirm-outside-availability-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeConfirmModal();
        }
    });

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeConfirmModal();
        }
    });
});
</script>
@endsection

