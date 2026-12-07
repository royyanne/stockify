<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Display master data change audit logs (Admin only).
     */
    public function index(Request $request): View
    {
        $eventFilter = $request->query('event');
        $typeFilter = $request->query('type');

        $query = AuditLog::with('user')->latest('id');

        if (in_array($eventFilter, ['created', 'updated', 'deleted'], true)) {
            $query->where('event', $eventFilter);
        }

        if ($typeFilter === 'item') {
            $query->where('auditable_type', Item::class);
        } elseif ($typeFilter === 'supplier') {
            $query->where('auditable_type', Supplier::class);
        }

        $logs = $query->paginate(15)->withQueryString();

        return view('audit-logs.index', [
            'logs' => $logs,
            'eventFilter' => $eventFilter,
            'typeFilter' => $typeFilter,
        ]);
    }
}
