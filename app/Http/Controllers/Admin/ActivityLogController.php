<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\DataTables;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    use DataTables;

    public function index()
    {
        return view('admin.activity-logs');
    }

    public function data(Request $request)
    {
        $q = ActivityLog::with('user:id,name,phone,role');
        if ($request->filled('role')) {
            $q->where('role', $request->role);
        }
        if ($request->filled('user_id')) {
            $q->where('user_id', (int) $request->user_id);
        }

        return $this->dt($request, $q, ['user.id', 'user.name', 'user.phone', 'ip_address', 'action', 'location'], [
            0 => 'id', 1 => null, 2 => 'action', 3 => 'ip_address', 4 => null, 5 => 'created_at',
        ], fn ($l) => [
            'id' => $l->id,
            'member_code' => $l->user?->member_code,
            'user' => $l->user?->name ?: 'Guest',
            'phone' => $l->user?->phone ?: '-',
            'role' => $l->role ?: '-',
            'action' => $l->action,
            'ip' => $l->ip_address ?: '-',
            'lat' => $l->latitude,
            'lng' => $l->longitude,
            'location' => $l->location ?: '-',
            'photo' => file_url($l->photo),
            'date' => tgl($l->created_at, true),
        ]);
    }
}
