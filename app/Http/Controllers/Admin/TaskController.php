<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\DataTables;
use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    use DataTables;

    public function index()
    {
        return view('admin.tasks');
    }

    public function data(Request $request)
    {
        return $this->dt($request, Task::query(), ['title', 'url', 'category'], [
            0 => 'id', 1 => 'title', 2 => 'url', 3 => 'commission', 4 => 'is_active',
        ], fn ($t) => [
            'id' => $t->id, 'title' => $t->title, 'description' => $t->description, 'url' => $t->url,
            'commission' => rupiah($t->commission), 'commission_raw' => $t->commission,
            'category' => $t->category, 'logo' => file_url($t->logo), 'is_active' => (bool) $t->is_active,
            'claims' => \App\Models\TaskClaim::where('task_id', $t->id)->count(),
        ]);
    }

    public function store(Request $request)
    {
        Task::create($this->validated($request));
        return response()->json(['ok' => true, 'message' => 'Task ditambahkan.']);
    }

    public function update(Request $request, Task $task)
    {
        $task->update($this->validated($request));
        return response()->json(['ok' => true, 'message' => 'Task diperbarui.']);
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json(['ok' => true, 'message' => 'Task dihapus.']);
    }

    private function validated(Request $request): array
    {
        $request->merge(['commission' => (int) preg_replace('/\D/', '', (string) $request->input('commission'))]);
        $d = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:50000',
            'url' => 'required|url|max:500',
            'commission' => 'required|integer|min:1',
            'category' => 'nullable|string|max:50',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ], ['url.url' => 'Link redirect harus URL valid (https://...).']);
        if (! empty($d['description'])) {
            $d['description'] = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $d['description']);
            $d['description'] = preg_replace('/\son\w+\s*=\s*(["\']).*?\1/i', '', $d['description']);
        }
        $d['category'] = $d['category'] ?: 'Marketplace';
        $d['is_active'] = $request->boolean('is_active');
        if ($request->hasFile('logo')) {
            $d['logo'] = $request->file('logo')->store('tasks', 'public');
        } else {
            unset($d['logo']);
        }
        return $d;
    }
}
