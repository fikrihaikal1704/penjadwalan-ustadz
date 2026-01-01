@props(['url' => null, 'text' => 'Kembali'])

@php
    $backUrl = $url ?? url()->previous();
@endphp

<a href="{{ $backUrl }}" class="inline-flex items-center space-x-2 text-teal-700 hover:text-teal-800 font-medium mb-6 transition-colors group">
    <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
    <span>{{ $text }}</span>
</a>


