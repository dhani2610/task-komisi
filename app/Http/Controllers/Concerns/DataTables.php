<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Helper server-side DataTables (tanpa package tambahan).
 * Data diambil per halaman lewat AJAX sehingga ringan walau datanya banyak.
 */
trait DataTables
{
    /**
     * @param array<int,string> $searchable kolom DB yang dicari (boleh "relasi.kolom")
     * @param array<int,string|null> $orderMap index kolom DataTables => kolom DB (null = tidak bisa di-sort)
     */
    protected function dt(Request $request, Builder $query, array $searchable, array $orderMap, callable $row)
    {
        $total = (clone $query)->count();

        if ($s = trim((string) $request->input('search.value'))) {
            $idNum = preg_match('/^#?kt-?0*(\d+)$/i', $s, $m) ? (int) $m[1] : (ctype_digit($s) ? (int) $s : null);
            $query->where(function ($q) use ($searchable, $s, $idNum) {
                foreach ($searchable as $col) {
                    if ($col === 'id' && $idNum !== null) {
                        $q->orWhere('id', $idNum);
                    } elseif (str_ends_with($col, '.id') && $idNum !== null) {
                        [$rel, $c] = explode('.', $col, 2);
                        $q->orWhereHas($rel, fn ($r) => $r->where($c, $idNum));
                    } elseif (str_contains($col, '.')) {
                        [$rel, $c] = explode('.', $col, 2);
                        $q->orWhereHas($rel, fn ($r) => $r->where($c, 'like', "%$s%"));
                    } else {
                        $q->orWhere($col, 'like', "%$s%");
                    }
                }
            });
        }

        $filtered = (clone $query)->count();

        $ord = $request->input('order.0');
        if ($ord && isset($orderMap[$ord['column']]) && $orderMap[$ord['column']]) {
            $query->orderBy($orderMap[$ord['column']], $ord['dir'] === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest('id');
        }

        $start = max(0, (int) $request->input('start', 0));
        $len = (int) $request->input('length', 10);
        $len = $len < 1 ? 10 : min($len, 100);

        $rows = $query->skip($start)->take($len)->get()->map($row)->values();

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $rows,
        ]);
    }

    protected function statusBadge(string $status): string
    {
        $map = [
            'pending' => ['Menunggu', 'amber'],
            'approved' => ['Disetujui', 'emerald'],
            'rejected' => ['Ditolak', 'rose'],
            'active' => ['Aktif', 'emerald'],
            'suspended' => ['Ditangguhkan', 'amber'],
            'blocked' => ['Diblokir', 'rose'],
        ];
        [$label, $c] = $map[$status] ?? [$status, 'slate'];
        return "<span class=\"badge badge-$c\">$label</span>";
    }
}
