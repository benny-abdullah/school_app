@extends('layouts.app')

@section('title', 'Tambah Aturan Tata Tertib Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Tambah Master Aturan Tata Tertib</h1>
            <p class="text-xs text-slate-500 mt-0.5">Definisikan kode pelanggaran, kategori bobot poin, dan arahan tindakan pembinaan.</p>
        </div>
        <a href="{{ route('admin.discipline-rules.index') }}" class="btn-outline text-xs px-3.5 py-2 flex items-center gap-1.5">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="card p-6 border-slate-200">
        <form action="{{ route('admin.discipline-rules.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Kode Aturan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Kode Aturan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="code" value="{{ old('code') }}" placeholder="Contoh: TAT-R07 / TAT-S06" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-mono font-bold text-slate-800 focus:outline-hidden focus:border-rose-500 focus:bg-white transition @error('code') border-rose-500 @enderror">
                    @error('code')
                        <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori Pelanggaran -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Kategori Pelanggaran <span class="text-rose-500">*</span>
                    </label>
                    <select name="category" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-semibold focus:outline-hidden focus:border-rose-500 focus:bg-white transition">
                        <option value="ringan" {{ old('category') === 'ringan' ? 'selected' : '' }}>Pelanggaran Ringan (5 - 10 Poin)</option>
                        <option value="sedang" {{ old('category') === 'sedang' ? 'selected' : '' }}>Pelanggaran Sedang (15 - 25 Poin)</option>
                        <option value="berat" {{ old('category') === 'berat' ? 'selected' : '' }}>Pelanggaran Berat (35 - 50 Poin)</option>
                    </select>
                </div>

                <!-- Nama / Deskripsi Pelanggaran -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Nama / Deskripsi Pelanggaran <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Mengotori lingkungan sekolah dengan sengaja" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden focus:border-rose-500 focus:bg-white transition @error('name') border-rose-500 @enderror">
                    @error('name')
                        <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Poin Pengurang -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Poin Pengurang (Minus) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 font-mono font-bold text-rose-500 text-xs">-</span>
                        <input type="number" name="points_deduction" value="{{ old('points_deduction', 5) }}" min="1" max="100" required
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-7 pr-4 py-2.5 text-xs font-mono font-bold text-slate-800 focus:outline-hidden focus:border-rose-500 focus:bg-white transition">
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Rentang standar: 5 s/d 50 poin per insiden.</p>
                </div>

                <!-- Status Aktif -->
                <div class="flex items-center pt-5">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 text-rose-600 rounded border-slate-300 focus:ring-rose-500">
                        <span class="text-xs font-bold text-slate-800">Aturan Langsung Aktif</span>
                    </label>
                </div>

                <!-- Rekomendasi Tindakan Pembinaan -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Rekomendasi Tindakan Pembinaan / Sanksi Edukatif
                    </label>
                    <textarea name="recommended_action" rows="3" placeholder="Contoh: Peringatan tertulis oleh wali kelas dan edukasi karakter budi pekerti."
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:outline-hidden focus:border-rose-500 focus:bg-white transition">{{ old('recommended_action') }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                <a href="{{ route('admin.discipline-rules.index') }}" class="btn-outline text-xs px-4 py-2.5">
                    Batal
                </a>
                <button type="submit" class="btn-primary text-xs px-5 py-2.5 flex items-center gap-2 shadow-xs cursor-pointer">
                    <i class="bi bi-check2-circle"></i>
                    <span>Simpan Aturan Baru</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
