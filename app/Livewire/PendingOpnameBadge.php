<?php

namespace App\Livewire;

use App\Models\StockOpname;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PendingOpnameBadge extends Component
{
    public function render()
    {
        $pendingCount = 0;

        if (Auth::check() && Auth::user()->isAdmin()) {
            $pendingCount = StockOpname::where('status', 'pending')->count();
        }

        return view('livewire.pending-opname-badge', [
            'pendingCount' => $pendingCount,
        ]);
    }
}
