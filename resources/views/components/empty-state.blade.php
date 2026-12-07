@props([
    'title' => 'Belum ada data tersedia',
    'description' => 'Data yang Anda cari atau catat akan tampil di sini.',
    'accent' => 'indigo',
])

@php
    $gradientClasses = $accent === 'teal'
        ? 'from-teal-50 via-emerald-50 to-white text-teal-600 ring-teal-200/60'
        : 'from-indigo-50 via-blue-50 to-white text-indigo-600 ring-indigo-200/60';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-12 px-6']) }}>
    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $gradientClasses }} ring-1 flex items-center justify-center shadow-xs mb-4">
        @if (isset($icon))
            {{ $icon }}
        @else
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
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
