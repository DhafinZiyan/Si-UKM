@props(['ukuran' => 'md'])

@php
    $kelas = $ukuran === 'sm' ? 'h-8 w-8' : 'h-9 w-9';
    $uid = 'siukm-' . uniqid();
@endphp

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none" aria-label="Logo SI-UKM UPI" class="{{ $kelas }} shrink-0 drop-shadow-sm">
    <defs>
        <linearGradient id="{{ $uid }}" x1="6" y1="4" x2="58" y2="60" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#4f46e5" />
            <stop offset="100%" stop-color="#0284c7" />
        </linearGradient>
    </defs>
    <rect x="4" y="4" width="56" height="56" rx="16" fill="url(#{{ $uid }})" />
    <path d="M18 46V30c0-7.73 6.27-14 14-14s14 6.27 14 14v16" stroke="#ffffff" stroke-width="3.6" stroke-linecap="round" />
    <path d="M14 46h36" stroke="#ffffff" stroke-width="3.6" stroke-linecap="round" />
    <path d="M25 46V33M32 46V29M39 46V33" stroke="#e0e7ff" stroke-width="3" stroke-linecap="round" />
    <path d="M32 10l2.1 4.4 4.9.7-3.5 3.4.8 4.8-4.3-2.3-4.3 2.3.8-4.8-3.5-3.4 4.9-.7L32 10z" fill="#fbbf24" />
</svg>
