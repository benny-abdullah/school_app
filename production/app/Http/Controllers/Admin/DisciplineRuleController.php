<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DisciplineRule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DisciplineRuleController extends Controller
{
    /**
     * Tampilkan Direktori Master Aturan Tata Tertib Sekolah
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category', 'all');

        $query = DisciplineRule::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($category !== 'all' && in_array($category, ['ringan', 'sedang', 'berat'])) {
            $query->where('category', $category);
        }

        $rules = $query->orderBy('category')->orderBy('points_deduction')->paginate(15)->withQueryString();

        $stats = [
            'total'  => DisciplineRule::count(),
            'ringan' => DisciplineRule::where('category', 'ringan')->count(),
            'sedang' => DisciplineRule::where('category', 'sedang')->count(),
            'berat'  => DisciplineRule::where('category', 'berat')->count(),
        ];

        return view('admin.discipline_rules.index', compact('rules', 'stats', 'search', 'category'));
    }

    /**
     * Tampilkan Form Tambah Aturan Baru
     */
    public function create()
    {
        return view('admin.discipline_rules.create');
    }

    /**
     * Simpan Aturan Baru ke Basis Data
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'               => 'required|string|max:20|unique:discipline_rules,code',
            'category'           => 'required|in:ringan,sedang,berat',
            'name'               => 'required|string|max:150',
            'points_deduction'   => 'required|integer|min:1|max:100',
            'recommended_action' => 'nullable|string|max:255',
            'is_active'          => 'boolean',
        ], [
            'code.required'      => 'Kode aturan wajib diisi.',
            'code.unique'        => 'Kode aturan tersebut sudah digunakan.',
            'name.required'      => 'Nama / deskripsi pelanggaran wajib diisi.',
            'points_deduction.required' => 'Poin pengurang wajib ditentukan.',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $rule = DisciplineRule::create($validated);

        ActivityLog::record(
            'CREATE_DISCIPLINE_RULE',
            'Master Tatib',
            "Menambahkan aturan tata tertib baru: {$rule->code} - {$rule->name} (Poin -{$rule->points_deduction})"
        );

        return redirect()->route('admin.discipline-rules.index')
            ->with('success', "Aturan tata tertib {$rule->code} berhasil ditambahkan!");
    }

    /**
     * Tampilkan Detail Aturan (Redirect ke Edit)
     */
    public function show(DisciplineRule $discipline_rule)
    {
        return redirect()->route('admin.discipline-rules.edit', $discipline_rule);
    }

    /**
     * Tampilkan Form Edit Aturan
     */
    public function edit(DisciplineRule $discipline_rule)
    {
        $rule = $discipline_rule;
        return view('admin.discipline_rules.edit', compact('rule'));
    }

    /**
     * Perbarui Aturan di Basis Data
     */
    public function update(Request $request, DisciplineRule $discipline_rule)
    {
        $rule = $discipline_rule;
        $validated = $request->validate([
            'code'               => ['required', 'string', 'max:20', Rule::unique('discipline_rules')->ignore($rule->id)],
            'category'           => 'required|in:ringan,sedang,berat',
            'name'               => 'required|string|max:150',
            'points_deduction'   => 'required|integer|min:1|max:100',
            'recommended_action' => 'nullable|string|max:255',
        ], [
            'code.required'      => 'Kode aturan wajib diisi.',
            'name.required'      => 'Nama pelanggaran wajib diisi.',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $rule->update($validated);

        ActivityLog::record(
            'UPDATE_DISCIPLINE_RULE',
            'Master Tatib',
            "Memperbarui aturan tata tertib {$rule->code}: {$rule->name}"
        );

        return redirect()->route('admin.discipline-rules.index')
            ->with('success', "Perubahan aturan {$rule->code} berhasil disimpan!");
    }

    /**
     * Toggle Status Aktif Aturan
     */
    public function toggle(DisciplineRule $discipline_rule)
    {
        $rule = $discipline_rule;
        $rule->is_active = !$rule->is_active;
        $rule->save();

        $statusStr = $rule->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::record(
            'TOGGLE_DISCIPLINE_RULE',
            'Master Tatib',
            "Mengubah status aturan {$rule->code} menjadi {$statusStr}"
        );

        return back()->with('info', "Aturan {$rule->code} telah {$statusStr}.");
    }

    /**
     * Hapus Aturan dengan Proteksi Anti-Orphan
     */
    public function destroy(DisciplineRule $discipline_rule)
    {
        $rule = $discipline_rule;
        // Proteksi: Jika aturan pernah digunakan dalam rekaman pelanggaran siswa, larang hapus fisik
        if ($rule->violations()->count() > 0) {
            return back()->with('error', "Aturan {$rule->code} tidak dapat dihapus karena telah terikat dengan {$rule->violations()->count()} riwayat pelanggaran siswa. Silakan gunakan opsi Nonaktifkan.");
        }

        $code = $rule->code;
        $rule->delete();

        ActivityLog::record(
            'DELETE_DISCIPLINE_RULE',
            'Master Tatib',
            "Menghapus master aturan tata tertib {$code}"
        );

        return redirect()->route('admin.discipline-rules.index')
            ->with('info', "Aturan {$code} berhasil dihapus dari sistem.");
    }
}
