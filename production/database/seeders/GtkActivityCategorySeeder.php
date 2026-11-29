<?php

namespace Database\Seeders;

use App\Models\GtkActivityCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class GtkActivityCategorySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $categories = [
            [
                'code'        => 'TM-KELAS',
                'name'        => 'Pembelajaran Tatap Muka di Kelas',
                'description' => 'Pelaksanaan proses belajar mengajar tatap muka interaktif bersama peserta didik di ruang kelas.',
                'sort_order'  => 1,
            ],
            [
                'code'        => 'PERANGKAT-AJAR',
                'name'        => 'Penyusunan Perangkat Ajar & Modul Asesmen',
                'description' => 'Perencanaan modul ajar, materi kurikulum, pembuatan lembar kerja, serta evaluasi asesmen formatif/sumatif.',
                'sort_order'  => 2,
            ],
            [
                'code'        => 'BIMBINGAN-SISWA',
                'name'        => 'Bimbingan Konseling & Pendampingan Karakter',
                'description' => 'Pendampingan kepribadian siswa, pembiasaan karakter positif, serta mediasi kendala belajar siswa asuhan.',
                'sort_order'  => 3,
            ],
            [
                'code'        => 'EKSTRAKURIKULER',
                'name'        => 'Pembinaan Minat Bakat & Ekstrakurikuler',
                'description' => 'Pelatihan dan pendampingan kegiatan ekstrakurikuler kepramukaan, seni, olahraga, sains, dan keagamaan.',
                'sort_order'  => 4,
            ],
            [
                'code'        => 'ADMIN-DAPODIK',
                'name'        => 'Administrasi Kelas & Pemutakhiran Dapodik',
                'description' => 'Pengelolaan buku administrasi wali kelas, penginputan nilai rapor, dan ketatausahaan data pokok kependidikan.',
                'sort_order'  => 5,
            ],
            [
                'code'        => 'KKG-DIKLAT',
                'name'        => 'Kegiatan KKG, Workshop & Pengembangan Keprofesian',
                'description' => 'Partisipasi aktif dalam forum KKG Gugus, pelatihan mandiri PMM, workshop kurikulum, dan seminar dinas.',
                'sort_order'  => 6,
            ],
            [
                'code'        => 'RAPAT-DINAS',
                'name'        => 'Rapat Koordinasi Dinas Dewan Guru & Sekolah',
                'description' => 'Menghadiri rapat dinas bulanan bersama Kepala Sekolah, rapat pleno komite, serta evaluasi program sekolah.',
                'sort_order'  => 7,
            ],
            [
                'code'        => 'PIKET-GERBANG',
                'name'        => 'Tugas Tambahan Piket & Pengawasan Gerbang',
                'description' => 'Penyambutan siswa di gerbang pagi (5S), pengawasan ketertiban lingkungan sekolah, dan piket harian.',
                'sort_order'  => 8,
            ],
            [
                'code'        => 'TUGAS-KHUSUS',
                'name'        => 'Penugasan Khusus Kedinasan Kepala Sekolah',
                'description' => 'Kepanitiaan kegiatan hari besar nasional/sekolah, tugas dinas luar, atau penugasan mandat dari pimpinan.',
                'sort_order'  => 9,
            ],
        ];

        foreach ($categories as $cat) {
            GtkActivityCategory::updateOrCreate(
                ['code' => $cat['code']],
                [
                    'name'        => $cat['name'],
                    'description' => $cat['description'],
                    'is_active'   => true,
                    'sort_order'  => $cat['sort_order'],
                    'created_by'  => $admin?->id,
                ]
            );
        }
    }
}
