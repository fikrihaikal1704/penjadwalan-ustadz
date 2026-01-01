@extends('layouts.app')

@section('title', 'Detail Masjid - ' . $masjid->nama_masjid)

@section('content')
<div class="px-4 py-6 sm:px-0">
    <x-back-button url="{{ route('ustadz.jadwals') }}" text="Kembali ke Jadwal" />

    <!-- Masjid Info Card -->
    <div class="card-3d p-6 sm:p-8 mb-8">
        <div class="flex flex-col lg:flex-row items-start gap-6 lg:gap-8">
            <!-- Masjid Photo/Icon -->
            @if($masjid->foto)
                <div class="w-full lg:w-72 lg:flex-shrink-0 mb-4 lg:mb-0">
                    <img src="{{ Storage::url($masjid->foto) }}"
                         alt="{{ $masjid->nama_masjid }}"
                         class="w-full h-56 sm:h-64 lg:h-80 object-cover rounded-2xl shadow-2xl border-4 border-white">
                </div>
            @else
                <div class="w-full lg:w-72 lg:flex-shrink-0 mb-4 lg:mb-0 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-2xl border-4 border-white h-56 sm:h-64 lg:h-80">
                    <svg class="w-20 h-20 sm:w-24 sm:h-24 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
            @endif

            <!-- Masjid Info -->
            <div class="flex-1 min-w-0 w-full lg:w-auto">
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 mb-6">{{ $masjid->nama_masjid }}</h1>

                <div class="space-y-5">
                    @if($masjid->alamat)
                        <div class="flex items-start gap-5">
                            <div class="flex-shrink-0 mt-0.5">
                                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-gray-600 text-base sm:text-lg leading-relaxed">{{ $masjid->alamat }}</p>
                            </div>
                        </div>
                    @endif

                    @if($masjid->kota || $masjid->provinsi)
                        <div class="flex items-start gap-5">
                            <div class="flex-shrink-0 mt-0.5">
                                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-gray-500 text-base sm:text-lg">
                                    @if($masjid->kota){{ $masjid->kota }}@endif
                                    @if($masjid->kota && $masjid->provinsi), @endif
                                    @if($masjid->provinsi){{ $masjid->provinsi }}@endif
                                </p>
                            </div>
                        </div>
                    @endif

                    @if($masjid->telepon)
                        <div class="flex items-center gap-5">
                            <div class="flex-shrink-0">
                                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <span class="text-gray-600 text-base sm:text-lg">{{ $masjid->telepon }}</span>
                        </div>
                    @endif
                </div>

                @if($masjid->deskripsi)
                    <div class="pt-6 mt-6 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi</h3>
                        <p class="text-gray-700 leading-relaxed text-base sm:text-lg">{{ $masjid->deskripsi }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Maps Section -->
    @if($masjid->latitude && $masjid->longitude)
    <div class="card-3d p-6 sm:p-8 mb-8" id="maps-container" style="position: relative; z-index: 1;">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 flex items-center gap-3">
                <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
                <span class="bg-gradient-to-r from-teal-100 to-emerald-100 px-4 py-2 rounded-lg border-2 border-teal-300 shadow-sm text-teal-800 font-semibold">Lokasi Masjid</span>
            </h2>

            <a href="https://www.google.com/maps?q={{ $masjid->latitude }},{{ $masjid->longitude }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-4 py-2 rounded-lg font-semibold text-sm shadow-md hover:shadow-lg transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Buka di Google Maps
            </a>
        </div>

        <div class="relative rounded-xl overflow-hidden border-2 border-teal-200 shadow-lg" style="position: relative; z-index: 1;">
            <div id="map" style="height: 350px; width: 100%; position: relative; z-index: 1;"></div>
        </div>
    </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('public.masjid.schedule', $masjid->id) }}"
           class="btn-primary text-white px-6 py-3 rounded-xl font-medium text-sm sm:text-base flex items-center justify-center gap-3 hover:shadow-lg transition-shadow">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Lihat Jadwal Masjid</span>
        </a>
    </div>
</div>

@if($masjid->latitude && $masjid->longitude)
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    .custom-popup .leaflet-popup-content-wrapper {
        padding: 0 !important;
        border-radius: 10px !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15) !important;
        overflow: hidden !important;
        background: transparent !important;
    }

    .custom-popup .leaflet-popup-content {
        margin: 0 !important;
        width: auto !important;
    }

    .custom-popup .leaflet-popup-tip {
        background: white !important;
        border: 1px solid #e5e7eb !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
    }

    .custom-popup .leaflet-popup-close-button {
        display: none !important;
    }

    /* Force gradient background on header */
    .masjid-popup-header,
    .custom-popup .masjid-popup-header {
        background: linear-gradient(135deg, #0d9488 0%, #059669 100%) !important;
        background-image: linear-gradient(135deg, #0d9488 0%, #059669 100%) !important;
    }

    /* Force white background on body */
    .masjid-popup-body,
    .custom-popup .masjid-popup-body {
        background: white !important;
        background-color: white !important;
    }

    /* Ensure text is visible */
    .masjid-popup-header h3,
    .custom-popup .masjid-popup-header h3 {
        color: white !important;
    }

    /* Custom masjid icon styling */
    .custom-masjid-icon {
        background: transparent !important;
        border: none !important;
    }

    /* Ensure maps container doesn't overlap navbar */
    #maps-container {
        position: relative;
        z-index: 1;
    }

    #map {
        position: relative;
        z-index: 1;
    }

    /* Leaflet popup z-index - harus lebih tinggi dari navbar tapi tidak overlap */
    .leaflet-popup {
        z-index: 1000 !important;
    }

    .leaflet-container {
        z-index: 1;
        position: relative;
    }

    /* Pastikan maps tidak sticky atau fixed */
    #maps-container {
        position: relative !important;
        top: auto !important;
    }

    /* Styling untuk label lokasi masjid di atas marker - Masjid yang sedang dilihat */
    .masjid-location-label-current {
        background: rgba(255, 255, 255, 0.95) !important;
        border: 2px solid #0d9488 !important;
        border-radius: 6px !important;
        padding: 4px 8px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        color: #0d9488 !important;
        box-shadow: 0 2px 8px rgba(13, 148, 136, 0.3) !important;
        white-space: nowrap !important;
        max-width: 200px !important;
        text-align: center !important;
        pointer-events: none !important;
    }

    .masjid-location-label-current::before {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-top: 6px solid #0d9488;
    }

    /* Styling untuk label lokasi masjid di atas marker - Masjid lain */
    .masjid-location-label-other {
        background: rgba(255, 255, 255, 0.95) !important;
        border: 2px solid #6b7280 !important;
        border-radius: 6px !important;
        padding: 4px 8px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        color: #6b7280 !important;
        box-shadow: 0 2px 8px rgba(107, 114, 128, 0.2) !important;
        white-space: nowrap !important;
        max-width: 200px !important;
        text-align: center !important;
        pointer-events: none !important;
    }

    .masjid-location-label-other::before {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-top: 6px solid #6b7280;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentLat = {{ $masjid->latitude }};
    const currentLng = {{ $masjid->longitude }};

    // Initialize map centered on current masjid with zoom level 15 (focused on current masjid)
    const map = L.map('map', {
        zoomControl: true,
        scrollWheelZoom: true
    }).setView([currentLat, currentLng], 15);

    // Add OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // Function to create popup HTML for masjid
    function createMasjidPopup(masjid, isCurrent = false) {
        const headerBg = isCurrent
            ? 'linear-gradient(135deg, #0d9488 0%, #059669 100%)'
            : 'linear-gradient(135deg, #6b7280 0%, #4b5563 100%)';

        return `
            <div class="masjid-popup-wrapper" style="min-width: 280px; max-width: 380px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
                <div class="masjid-popup-header" style="background: ${headerBg} !important; padding: 14px 18px; border-radius: 10px 10px 0 0; position: relative; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <button class="masjid-popup-close-btn" onclick="this.closest('.leaflet-popup-content-wrapper').parentElement.remove()"
                            style="position: absolute; top: 10px; right: 10px; background: rgba(255,255,255,0.25); border: none; color: white; width: 26px; height: 26px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: bold; transition: all 0.2s; line-height: 1; z-index: 10;"
                            onmouseover="this.style.background='rgba(255,255,255,0.35)'; this.style.transform='scale(1.1)'"
                            onmouseout="this.style.background='rgba(255,255,255,0.25)'; this.style.transform='scale(1)'"
                            title="Tutup">×</button>
                    <h3 style="color: white !important; font-size: 20px; font-weight: 700; margin: 0; padding-right: 35px; line-height: 1.4; text-shadow: 0 1px 2px rgba(0,0,0,0.1);">${masjid.nama_masjid}</h3>
                </div>
                <div class="masjid-popup-body" style="background: white !important; padding: 18px; border-radius: 0 0 10px 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.12); border-top: 3px solid ${isCurrent ? '#0d9488' : '#6b7280'};">
                    ${masjid.alamat ? `
                        <div style="display: flex; align-items: flex-start; gap: 12px;">
                            <div style="flex-shrink: 0; margin-top: 2px;">
                                <svg style="width: 20px; height: 20px; color: ${isCurrent ? '#0d9488' : '#6b7280'};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <p style="color: #374151; font-size: 14px; line-height: 1.7; margin: 0; word-wrap: break-word; flex: 1;">${masjid.alamat}</p>
                        </div>
                    ` : ''}
                    ${(masjid.kota || masjid.provinsi) ? `
                        <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e5e7eb;">
                            <p style="color: #6b7280; font-size: 13px; margin: 0; line-height: 1.6;">
                                ${masjid.kota || ''}${masjid.kota && masjid.provinsi ? ', ' : ''}${masjid.provinsi || ''}
                            </p>
                        </div>
                    ` : ''}
                </div>
            </div>
        `;
    }

    // Add all masjids markers
    @if(isset($allMasjids) && $allMasjids->count() > 0)
        @php
            $masjidsData = $allMasjids->map(function($m) use ($masjid) {
                return [
                    'id' => $m->id,
                    'nama_masjid' => $m->nama_masjid,
                    'alamat' => $m->alamat ?? '',
                    'kota' => $m->kota ?? '',
                    'provinsi' => $m->provinsi ?? '',
                    'latitude' => (float)$m->latitude,
                    'longitude' => (float)$m->longitude,
                    'is_current' => $m->id == $masjid->id
                ];
            })->values();
        @endphp
        const allMasjids = @json($masjidsData);

        allMasjids.forEach(function(masjid) {
            const isCurrent = masjid.id === {{ $masjid->id }};

            // Create custom icon for current masjid (teal, larger) and others (gray, smaller)
            const iconColor = isCurrent ? '#0d9488' : '#6b7280';
            const iconSize = isCurrent ? 40 : 30;
            const iconBorder = isCurrent ? 4 : 3;
            const iconFontSize = isCurrent ? 22 : 18;
            const iconAnchorX = isCurrent ? 20 : 15;
            const iconAnchorY = isCurrent ? 40 : 30;

            const icon = L.divIcon({
                className: 'custom-masjid-icon',
                html: `<div style="background: ${iconColor}; width: ${iconSize}px; height: ${iconSize}px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: ${iconBorder}px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
                    <div style="transform: rotate(45deg); color: white; font-size: ${iconFontSize}px; line-height: ${iconSize}px; text-align: center;">🕌</div>
                </div>`,
                iconSize: [iconSize, iconSize],
                iconAnchor: [iconAnchorX, iconAnchorY],
                popupAnchor: [0, -iconAnchorY]
            });

            const marker = L.marker([masjid.latitude, masjid.longitude], { icon: icon }).addTo(map);

            // Add permanent label above marker showing jalan/lokasi
            if (masjid.alamat) {
                // Extract jalan name from alamat (take first part before comma or first 30 chars)
                let jalanLabel = masjid.alamat;
                if (jalanLabel.includes(',')) {
                    jalanLabel = jalanLabel.split(',')[0].trim();
                }
                if (jalanLabel.length > 30) {
                    jalanLabel = jalanLabel.substring(0, 30) + '...';
                }

                // Adjust label offset based on icon size
                const labelOffset = isCurrent ? -45 : -35;
                const labelClass = isCurrent ? 'masjid-location-label-current' : 'masjid-location-label-other';

                marker.bindTooltip(jalanLabel, {
                    permanent: true,
                    direction: 'top',
                    className: labelClass,
                    offset: [0, labelOffset]
                });
            }

            const popupHTML = createMasjidPopup(masjid, isCurrent);

            marker.bindPopup(popupHTML, {
                maxWidth: 380,
                className: 'custom-popup',
                closeButton: false
            });

            // Open popup for current masjid
            if (isCurrent) {
                marker.openPopup();
            }
        });

        // Ensure map is focused on current masjid after all markers are added
        map.setView([currentLat, currentLng], 15);
    @else
        // Fallback: only show current masjid if no other masjids
        const icon = L.divIcon({
            className: 'custom-masjid-icon',
            html: `<div style="background: #0d9488; width: 40px; height: 40px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 4px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);">
                <div style="transform: rotate(45deg); color: white; font-size: 22px; line-height: 40px; text-align: center;">🕌</div>
            </div>`,
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -40]
        });

        const marker = L.marker([currentLat, currentLng], { icon: icon }).addTo(map);

        // Add permanent label above marker showing jalan/lokasi
        @if($masjid->alamat)
            @php
                $jalanLabel = $masjid->alamat;
                if (strpos($jalanLabel, ',') !== false) {
                    $jalanLabel = trim(explode(',', $jalanLabel)[0]);
                }
                if (strlen($jalanLabel) > 30) {
                    $jalanLabel = substr($jalanLabel, 0, 30) . '...';
                }
            @endphp
            marker.bindTooltip('{{ addslashes($jalanLabel) }}', {
                permanent: true,
                direction: 'top',
                className: 'masjid-location-label-current',
                offset: [0, -45]
            });
        @endif

        const popupHTML = createMasjidPopup({
            nama_masjid: '{{ $masjid->nama_masjid }}',
            alamat: '{{ $masjid->alamat ?? '' }}',
            kota: '{{ $masjid->kota ?? '' }}',
            provinsi: '{{ $masjid->provinsi ?? '' }}'
        }, true);

        marker.bindPopup(popupHTML, {
            maxWidth: 380,
            className: 'custom-popup',
            closeButton: false
        }).openPopup();
    @endif
});
</script>
@endif
@endsection

