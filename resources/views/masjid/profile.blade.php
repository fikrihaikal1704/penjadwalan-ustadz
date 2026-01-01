@extends('layouts.app')

@section('title', 'Profil Masjid')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <x-back-button url="{{ route('masjid.dashboard') }}" text="Kembali ke Dashboard" />
    
    <h1 class="text-3xl sm:text-4xl font-bold gradient-text mb-6 mt-4">Profil Masjid</h1>
    
    <div class="card-3d p-6 sm:p-8">
        <form action="{{ route('masjid.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nama_masjid" class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Nama Masjid</span>
                        </span>
                    </label>
                    <input type="text" name="nama_masjid" id="nama_masjid" required
                           value="{{ old('nama_masjid', $masjid->nama_masjid ?? '') }}"
                           class="mt-1 block w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all">
                </div>
                
                <div>
                    <label for="telepon" class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>Telepon</span>
                        </span>
                    </label>
                    <input type="text" name="telepon" id="telepon"
                           value="{{ old('telepon', $masjid->telepon ?? '') }}"
                           class="mt-1 block w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all">
                </div>
                
                <div class="md:col-span-2">
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Alamat</span>
                        </span>
                    </label>
                    <textarea name="alamat" id="alamat" rows="3" required
                              class="mt-1 block w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all">{{ old('alamat', $masjid->alamat ?? '') }}</textarea>
                </div>
                
                <div>
                    <label for="kota" class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                            </svg>
                            <span>Kota</span>
                        </span>
                    </label>
                    <input type="text" name="kota" id="kota" required
                           value="{{ old('kota', $masjid->kota ?? '') }}"
                           class="mt-1 block w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all">
                </div>
                
                <div>
                    <label for="provinsi" class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                            </svg>
                            <span>Provinsi</span>
                        </span>
                    </label>
                    <input type="text" name="provinsi" id="provinsi" required
                           value="{{ old('provinsi', $masjid->provinsi ?? '') }}"
                           class="mt-1 block w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all">
                </div>
                
                <div class="md:col-span-2">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                            </svg>
                            <span>Deskripsi</span>
                        </span>
                    </label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                              class="mt-1 block w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all">{{ old('deskripsi', $masjid->deskripsi ?? '') }}</textarea>
                </div>
                
                <div class="md:col-span-2">
                    <label for="foto" class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Foto Masjid</span>
                        </span>
                    </label>
                    <input type="file" name="foto" id="foto" accept="image/*"
                           class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 transition-all">
                    @if($masjid && $masjid->foto)
                        <div class="mt-4">
                            <img src="{{ asset('storage/' . $masjid->foto) }}" alt="Foto Masjid" class="h-32 w-32 object-cover rounded-xl shadow-md border-2 border-teal-200">
                        </div>
                    @endif
                </div>
                
                <!-- Maps Section -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                            </svg>
                            <span>Lokasi Masjid di Peta</span>
                        </span>
                    </label>
                    <p class="text-xs text-gray-500 mb-3">Geser marker atau klik di peta untuk menentukan lokasi masjid</p>
                    
                    <div class="relative rounded-xl overflow-hidden border-2 border-gray-200 shadow-lg">
                        <div id="map" style="height: 400px; width: 100%;"></div>
                    </div>
                    
                    <div class="mt-4 grid grid-cols-2 gap-4">
                        <div>
                            <label for="latitude" class="block text-xs font-medium text-gray-600 mb-1">Latitude</label>
                            <input type="text" name="latitude" id="latitude" readonly
                                   value="{{ old('latitude', $masjid->latitude ?? '') }}"
                                   class="block w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                        </div>
                        <div>
                            <label for="longitude" class="block text-xs font-medium text-gray-600 mb-1">Longitude</label>
                            <input type="text" name="longitude" id="longitude" readonly
                                   value="{{ old('longitude', $masjid->longitude ?? '') }}"
                                   class="block w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex gap-4">
                <button type="submit" class="btn-primary text-white px-8 py-3 rounded-xl font-medium text-sm sm:text-base flex items-center gap-3 hover:shadow-lg transition-shadow">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
                <a href="{{ route('masjid.dashboard') }}" class="px-6 py-3 border-2 border-gray-300 rounded-xl font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let map;
let marker;

// Initialize map
function initMap() {
    // Default location: Indonesia center
    const defaultLat = {{ $masjid->latitude ?? '-0.7893' }};
    const defaultLng = {{ $masjid->longitude ?? '113.9213' }};
    
    // Initialize map
    map = L.map('map').setView([defaultLat, defaultLng], 13);
    
    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);
    
    // Add marker
    marker = L.marker([defaultLat, defaultLng], {draggable: true}).addTo(map);
    
    // Update coordinates when marker is dragged
    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        document.getElementById('latitude').value = position.lat.toFixed(8);
        document.getElementById('longitude').value = position.lng.toFixed(8);
    });
    
    // Update marker position when map is clicked
    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        document.getElementById('latitude').value = e.latlng.lat.toFixed(8);
        document.getElementById('longitude').value = e.latlng.lng.toFixed(8);
    });
    
    // Update coordinates display initially
    document.getElementById('latitude').value = defaultLat.toFixed(8);
    document.getElementById('longitude').value = defaultLng.toFixed(8);
}

// Initialize map when page loads
document.addEventListener('DOMContentLoaded', initMap);
</script>
@endsection
