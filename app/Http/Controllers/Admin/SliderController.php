<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\DataTables;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    use DataTables;

    public function index()
    {
        return view('admin.sliders');
    }

    public function data(Request $request)
    {
        $q = Slider::query()->orderBy('sort_order');
        return $this->dt($request, $q, ['badge', 'title', 'subtitle'], [
            0 => 'sort_order', 1 => 'title', 2 => 'is_active',
        ], fn ($s) => [
            'id' => $s->id,
            'badge' => $s->badge,
            'title' => $s->title,
            'subtitle' => $s->subtitle,
            'image' => file_url($s->image),
            'sort_order' => $s->sort_order,
            'is_active' => (bool) $s->is_active,
        ]);
    }

    public function store(Request $request)
    {
        Slider::create($this->validated($request));
        return response()->json(['ok' => true, 'message' => 'Slider ditambahkan.']);
    }

    public function update(Request $request, Slider $slider)
    {
        $slider->update($this->validated($request));
        return response()->json(['ok' => true, 'message' => 'Slider diperbarui.']);
    }

    public function destroy(Slider $slider)
    {
        $slider->delete();
        return response()->json(['ok' => true, 'message' => 'Slider dihapus.']);
    }

    private function validated(Request $request): array
    {
        $d = $request->validate([
            'badge' => 'required|string|max:60',
            'title' => 'required|string|max:150',
            'subtitle' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);
        $d['sort_order'] = (int) ($d['sort_order'] ?? 0);
        $d['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('image')) {
            $d['image'] = $request->file('image')->store('sliders', 'public');
        } else {
            unset($d['image']);
        }
        return $d;
    }
}
