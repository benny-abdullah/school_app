<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\GtkActivityCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GtkActivityCategoryController extends Controller
{
    /**
     * Tampilkan Direktori Master Kategori Kegiatan Kedinasan GTK
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $statusFilter = $request->input('status', 'all');

        $query = GtkActivityCategory::withCount('performances')
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($statusFilter !== 'all') {
            $query->where('is_active', $statusFilter === 'active');
        }

        $categories = $query->paginate(15)->withQueryString();

        $stats = [
            'total'    => GtkActivityCategory::count(),
            'active'   => GtkActivityCategory::where('is_active', true)->count(),
            'inactive' => GtkActivityCategory::where('is_active', false)->count(),
        ];

        return view('performance_categories.index', compact('categories', 'stats', 'search', 'statusFilter'));
    }

    /**
     * Form Tambah Kategori (Redirect ke Modal Index)
     */
    public function create()
    {
        return redirect()->route('performance-categories.index', ['action' => 'create']);
    }

    /**
     * Tampilkan Detail Kategori (Redirect ke Index)
     */
    public function show(GtkActivityCategory $category)
    {
        return redirect()->route('performance-categories.index', ['highlight' => $category->id]);
    }

    /**
     * Form Edit Kategori (Redirect ke Modal Index)
     */
    public function edit(GtkActivityCategory $category)
    {
        return redirect()->route('performance-categories.index', ['edit' => $category->id]);
    }

    /**
     * Simpan Kategori Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => 'required|string|max:50|unique:gtk_activity_categories,code',
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ], [
            'code.required' => 'Kode kategori wajib diisi.',
            'code.unique'   => 'Kode kategori sudah digunakan, gunakan kode lain.',
            'name.required' => 'Nama kategori kegiatan kedinasan wajib diisi.',
        ]);

        $category = GtkActivityCategory::create([
            'code'        => strtoupper(Str::slug($validated['code'], '-')),
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'sort_order'  => $validated['sort_order'] ?? (GtkActivityCategory::max('sort_order') + 1),
            'is_active'   => $request->has('is_active') ? true : false,
            'created_by'  => Auth::id(),
        ]);

        ActivityLog::record(
            'CREATE_PERFORMANCE_CATEGORY',
            'Master Kategori Kinerja',
            "Membuat kategori kegiatan baru: {$category->name} ({$category->code})"
        );

        return back()->with('success', "Kategori '{$category->name}' berhasil ditambahkan ke master kegiatan!");
    }

    /**
     * Perbarui Kategori
     */
    public function update(Request $request, GtkActivityCategory $category)
    {
        $validated = $request->validate([
            'code'        => "required|string|max:50|unique:gtk_activity_categories,code,{$category->id}",
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer|min:0',
            'is_active'   => 'nullable|boolean',
        ], [
            'code.required' => 'Kode kategori wajib diisi.',
            'code.unique'   => 'Kode kategori sudah digunakan.',
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        $category->update([
            'code'        => strtoupper(Str::slug($validated['code'], '-')),
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'sort_order'  => $validated['sort_order'] ?? $category->sort_order,
            'is_active'   => $request->has('is_active') ? true : false,
        ]);

        ActivityLog::record(
            'UPDATE_PERFORMANCE_CATEGORY',
            'Master Kategori Kinerja',
            "Memperbarui kategori kegiatan: {$category->name} ({$category->code})"
        );

        return back()->with('success', "Kategori kegiatan '{$category->name}' berhasil diperbarui!");
    }

    /**
     * Toggle Aktif / Nonaktif
     */
    public function toggle(GtkActivityCategory $category)
    {
        $category->update([
            'is_active' => !$category->is_active,
        ]);

        $statusStr = $category->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::record(
            'TOGGLE_PERFORMANCE_CATEGORY',
            'Master Kategori Kinerja',
            "Mengubah status kategori {$category->name} menjadi {$statusStr}"
        );

        return back()->with('info', "Kategori '{$category->name}' telah {$statusStr}.");
    }

    /**
     * Hapus Kategori Aman (Anti-Orphan Protection)
     */
    public function destroy(GtkActivityCategory $category)
    {
        $usageCount = $category->performances()->count();

        if ($usageCount > 0) {
            return back()->with('error', "Kategori '{$category->name}' tidak dapat dihapus karena telah digunakan pada {$usageCount} laporan kinerja GTK. Anda dapat menonaktifkan statusnya agar tidak muncul pada form pengisian baru.");
        }

        $categoryName = $category->name;
        $category->delete();

        ActivityLog::record(
            'DELETE_PERFORMANCE_CATEGORY',
            'Master Kategori Kinerja',
            "Menghapus kategori kegiatan: {$categoryName}"
        );

        return back()->with('success', "Kategori '{$categoryName}' berhasil dihapus dari master data.");
    }
}
