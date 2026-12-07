<span wire:poll.30s class="inline-flex items-center">
    @if ($pendingCount > 0)
        <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full text-[10px] font-black bg-rose-500 text-white">
            {{ $pendingCount }}
        </span>
    @endif
</span>
