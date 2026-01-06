<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Jadwal Ustadz') - {{ config('app.name') }}</title>

    <!-- Google Fonts - Arabic & Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon libraries for admin (Font Awesome & Lucide) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-1hctKqzLMhJ9EUo0yEULs/XE6Vws6M5c2q6n+c/YhtNn35no0QW6F0qHtD4BGaFtVvHG9yG3KXW52qTS3wGxkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Fallback jika Vite tidak ter-load -->
    @production
        @php
            $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
            $cssFile = $manifest['resources/css/app.css']['file'] ?? null;
            $jsFile = $manifest['resources/js/app.js']['file'] ?? null;
        @endphp
        @if($cssFile)
            <link rel="stylesheet" href="{{ asset('build/' . $cssFile) }}">
        @endif
        @if($jsFile)
            <script src="{{ asset('build/' . $jsFile) }}" defer></script>
        @endif
    @endproduction

    <style>
        :root {
            --islamic-green: #0d9488;
            --islamic-green-dark: #0f766e;
            --islamic-green-light: #14b8a6;
            --islamic-gold: #d4af37;
            --islamic-cream: #fef9e7;
            --islamic-white: #ffffff;
            --islamic-shadow: rgba(13, 148, 136, 0.1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0fdfa 0%, #e6fffa 50%, #f0fdfa 100%);
            min-height: 100vh;
        }

        .arabic-text {
            font-family: 'Amiri', serif;
        }

        .card-3d {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(13, 148, 136, 0.1),
                        0 1px 8px rgba(0, 0, 0, 0.05),
                        inset 0 1px 0 rgba(255, 255, 255, 0.8);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(13, 148, 136, 0.1);
        }

        .card-3d:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(13, 148, 136, 0.15),
                        0 5px 15px rgba(0, 0, 0, 0.1),
                        inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--islamic-green) 0%, var(--islamic-green-dark) 100%);
            box-shadow: 0 4px 15px rgba(13, 148, 136, 0.3),
                        inset 0 1px 0 rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--islamic-green-dark) 0%, var(--islamic-green) 100%);
            box-shadow: 0 6px 20px rgba(13, 148, 136, 0.4),
                        inset 0 1px 0 rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .navbar-3d {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(240, 253, 250, 0.95) 100%);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(13, 148, 136, 0.1),
                        0 1px 3px rgba(0, 0, 0, 0.05);
            border-bottom: 2px solid rgba(13, 148, 136, 0.1);
        }

        .badge-3d {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1),
                        inset 0 1px 0 rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--islamic-green) 0%, var(--islamic-green-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Remove underline from links */
        a {
            text-decoration: none;
        }

        a:hover {
            text-decoration: none;
        }

        /* Ensure gradient text doesn't have underline */
        .gradient-text {
            text-decoration: none !important;
        }

        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #0d9488;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #0f766e;
        }

        /* Prevent overflow and ensure responsive design */
        * {
            max-width: 100%;
        }

        img, svg {
            max-width: 100%;
            height: auto;
        }

        /* Ensure cards don't overflow */
        .card-3d {
            max-width: 100%;
            overflow: hidden;
        }

        /* Line clamp utility */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Modal state: lock background and ensure consistent overlay behavior */
        body.modal-open {
            overflow: hidden; /* prevent scroll while modal is open */
        }
    </style>
</head>
<body class="bg-linear-to-br from-teal-50 via-emerald-50 to-teal-50">
    <!-- Navigation Bar -->
    <nav class="navbar-3d sticky top-0 z-50 bg-white shadow-lg border-b-2 border-teal-100">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8">
            <div class="flex justify-between items-center min-h-20 py-3">
                <!-- Logo Section -->
                <div class="flex items-center space-x-2 sm:space-x-4 shrink-0">
                    <a href="{{ route('public.schedule') }}" class="flex items-center space-x-2 sm:space-x-3 group no-underline">
                        <div class="bg-gradient-to-br from-teal-500 to-emerald-600 p-2 sm:p-3 rounded-xl sm:rounded-2xl shadow-lg transform group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </div>
                        <div class="hidden sm:block">
                            <h1 class="text-lg sm:text-2xl font-bold gradient-text leading-tight">Jadwal Ustadz</h1>
                            <p class="text-xs sm:text-sm text-gray-600 arabic-text">نظام جدولة المحاضرات</p>
                        </div>
                        <div class="sm:hidden">
                            <h1 class="text-lg font-bold gradient-text">Jadwal</h1>
                        </div>
                    </a>
                </div>

                <!-- Jadwal Publik Button -->
                <div class="flex items-center space-x-2 sm:space-x-4 shrink-0">
                    <a href="{{ route('public.schedule') }}" class="bg-white hover:bg-teal-50 border-2 border-teal-500 text-teal-700 px-3 sm:px-5 py-2 sm:py-2.5 rounded-full font-semibold text-xs sm:text-sm whitespace-nowrap shadow-md hover:shadow-lg transition-all duration-200 flex items-center space-x-2">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="hidden sm:inline">Jadwal Publik</span>
                        <span class="sm:hidden">Jadwal</span>
                    </a>
                </div>

                <!-- User Section - Responsive -->
                <div class="flex items-center space-x-2 sm:space-x-4 shrink-0">
                    @auth
                        <!-- User Info - Hidden on mobile, shown on tablet+ -->
                        <div class="hidden md:flex items-center space-x-3 bg-white px-3 py-2 rounded-full shadow-md border-2 border-gray-200">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-teal-400 to-emerald-500 rounded-full flex items-center justify-center text-white font-bold shadow-lg text-sm sm:text-base">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="hidden lg:block">
                                <p class="text-xs sm:text-sm font-semibold text-gray-800 leading-tight">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] sm:text-xs text-gray-500">{{ ucfirst(Auth::user()->role) }}</p>
                            </div>
                        </div>

                        <!-- Dashboard Button -->
                        @if(Auth::user()->isAdmin())
                            <div class="relative group">
                                <a href="{{ route('admin.dashboard') }}" class="bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white px-3 sm:px-6 py-2 sm:py-2.5 rounded-full font-semibold text-xs sm:text-sm whitespace-nowrap shadow-lg hover:shadow-xl transition-all duration-200 inline-flex items-center space-x-2">
                                    <span class="hidden sm:flex items-center space-x-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                        <span>Dashboard</span>
                                        <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                                    </span>
                                    <span class="sm:hidden">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                    </span>
                                </a>

                                <!-- Dropdown Menu -->
                                <div class="absolute left-0 mt-0 w-56 bg-white rounded-xl shadow-xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 py-2">
                                    <a href="{{ route('admin.masjids.index') }}" class="block px-4 py-2.5 hover:bg-teal-50 text-gray-700 hover:text-teal-700 font-medium text-sm flex items-center space-x-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        <span>Kelola Masjid</span>
                                    </a>
                                    <a href="{{ route('admin.ustadzs.index') }}" class="block px-4 py-2.5 hover:bg-teal-50 text-gray-700 hover:text-teal-700 font-medium text-sm flex items-center space-x-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        <span>Kelola Ustadz</span>
                                    </a>
                                    <a href="{{ route('admin.kategoris.index') }}" class="block px-4 py-2.5 hover:bg-teal-50 text-gray-700 hover:text-teal-700 font-medium text-sm flex items-center space-x-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                        <span>Kelola Kategori</span>
                                    </a>
                                    <div class="border-t border-gray-200 my-2"></div>
                                    <a href="{{ route('admin.users') }}" class="block px-4 py-2.5 hover:bg-teal-50 text-gray-700 hover:text-teal-700 font-medium text-sm flex items-center space-x-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        <span>Semua Pengguna</span>
                                    </a>
                                </div>
                            </div>
                        @elseif(Auth::user()->isMasjid())
                            <a href="{{ route('masjid.dashboard') }}" class="bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white px-3 sm:px-6 py-2 sm:py-2.5 rounded-full font-semibold text-xs sm:text-sm whitespace-nowrap shadow-lg hover:shadow-xl transition-all duration-200">
                                <span class="hidden sm:flex items-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                    <span>Dashboard</span>
                                </span>
                                <span class="sm:hidden">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                </span>
                            </a>
                        @elseif(Auth::user()->isUstadz())
                            <a href="{{ route('ustadz.dashboard') }}" class="bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white px-3 sm:px-6 py-2 sm:py-2.5 rounded-full font-semibold text-xs sm:text-sm whitespace-nowrap shadow-lg hover:shadow-xl transition-all duration-200">
                                <span class="hidden sm:flex items-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span>Dashboard</span>
                                </span>
                                <span class="sm:hidden">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </span>
                            </a>
                        @endif

                        <!-- Logout Button -->
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 sm:px-5 py-2 sm:py-2.5 rounded-full font-semibold text-xs sm:text-sm transition-all duration-300 shadow-lg hover:shadow-xl">
                                <span class="hidden sm:flex items-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    <span>Keluar</span>
                                </span>
                                <span class="sm:hidden">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                </span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-white border-2 border-teal-500 text-teal-700 hover:bg-teal-50 px-3 sm:px-5 py-2 sm:py-2.5 rounded-full font-semibold text-xs sm:text-sm transition-all duration-300 whitespace-nowrap shadow-md hover:shadow-lg">
                            <span class="hidden sm:inline">Masuk</span>
                            <span class="sm:hidden">Login</span>
                        </a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 text-white px-3 sm:px-6 py-2 sm:py-2.5 rounded-full font-semibold text-xs sm:text-sm whitespace-nowrap shadow-lg hover:shadow-xl transition-all duration-200">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Alert Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        @if(session('success'))
            <div class="card-3d bg-linear-to-r from-green-50 to-emerald-50 border-green-200 mb-4 p-4 animate-slide-down">
                <div class="flex items-center space-x-3">
                    <div class="shrink-0">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('warning'))
            <div class="card-3d bg-linear-to-r from-yellow-50 to-amber-50 border-yellow-200 mb-4 p-4 animate-slide-down">
                <div class="flex items-center space-x-3">
                    <div class="shrink-0">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <p class="text-yellow-800 font-medium">{{ session('warning') }}</p>
                </div>
            </div>
        @endif

        @if(session('info'))
            <div class="card-3d bg-linear-to-r from-blue-50 to-cyan-50 border-blue-200 mb-4 p-4 animate-slide-down">
                <div class="flex items-center space-x-3">
                    <div class="shrink-0">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-blue-800 font-medium">{{ session('info') }}</p>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="card-3d bg-linear-to-r from-red-50 to-rose-50 border-red-200 mb-4 p-4 animate-slide-down">
                    <div class="flex items-start space-x-3">
                    <div class="shrink-0">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-red-800 font-semibold mb-2">Terjadi kesalahan:</p>
                        <ul class="list-disc list-inside text-red-700 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-teal-900 to-emerald-900 text-white mt-16 shadow-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4 flex items-center space-x-2 space-x-reverse text-white">
                        <span class="arabic-text text-2xl">📿</span>
                        <span>Jadwal Ustadz</span>
                    </h3>
                    <p class="text-white text-base leading-relaxed opacity-90">Sistem manajemen jadwal ceramah yang modern dan profesional.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4 text-white text-xl">Tautan Cepat</h4>
                    <ul class="space-y-3 text-base text-white">
                        <li><a href="{{ route('public.schedule') }}" class="hover:text-teal-200 transition-colors hover:underline font-medium">📅 Jadwal Publik</a></li>
                        @guest
                            <li><a href="{{ route('login') }}" class="hover:text-teal-200 transition-colors hover:underline font-medium">🔐 Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-teal-200 transition-colors hover:underline font-medium">📝 Daftar</a></li>
                        @endguest
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4 text-white text-xl">Kontak</h4>
                    <p class="text-base text-white font-medium">📧 Email: info@jadwalustadz.com</p>
                    <p class="text-base text-white mt-4 arabic-text">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
                </div>
            </div>
            <div class="border-t-2 border-white/30 mt-8 pt-8 text-center text-base text-white font-medium">
                <p>&copy; {{ date('Y') }} Jadwal Ustadz. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        // Setup CSRF token for AJAX requests
        document.addEventListener('DOMContentLoaded', function() {
            const token = document.querySelector('meta[name="csrf-token"]');
            if (token) {
                window.Laravel = {
                    csrfToken: token.getAttribute('content')
                };
            }

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
        });
    </script>

    <style>
        @keyframes slide-down {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-down {
            animation: slide-down 0.3s ease-out;
        }

        @keyframes fade-in {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes scale-up {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.2s ease-out;
        }

        .animate-scale-up {
            animation: scale-up 0.3s ease-out;
        }
    </style>

    @stack('scripts')
</body>
</html>

<script>
    // Activate Lucide icons if used in templates (data-lucide="icon-name")
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    });
</script>
