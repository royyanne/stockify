@props([
    'title' => 'Belum ada data tersedia',
    'description' => 'Data yang Anda cari atau catat akan tampil di sini.',
    'accent' => 'indigo',
    'variant' => 'box',
])

@php
    $gradientClasses = $accent === 'teal'
        ? 'from-teal-50 via-emerald-50 to-white text-teal-600 ring-emerald-200/70'
        : 'from-indigo-50 via-blue-50 to-white text-indigo-600 ring-indigo-200/60';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-12 px-6']) }}>
    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br {{ $gradientClasses }} ring-1 flex items-center justify-center shadow-xs mb-4">
        @if (isset($icon))
            {{ $icon }}
        @elseif ($variant === 'warehouse')
            <!-- Warehouse Rack & Box SVG -->
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 20V5a1 1 0 011-1h14a1 1 0 011 1v15M4 11h16M4 17h16M8 7h3v4H8zm5 0h3v4h-3zm-5 6h4v4H8z" />
            </svg>
        @elseif ($variant === 'clipboard')
            <!-- Inspection Clipboard SVG -->
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
        @else
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
        @endif
    </div>
    <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">{{ $title }}</h3>
    <p class="mt-1 text-xs text-slate-500 max-w-sm leading-relaxed">{{ $description }}</p>
    @if (isset($action))
        <div class="mt-4">
            {{ $action }}
        </div>
    @endif
</div>
