<?php

namespace Database\Seeders;

use App\Models\DisciplineRule;
use Illuminate\Database\Seeder;

class DisciplineRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rules = [
            // Kategori Ringan (Poin 5 - 10)
            [
                'code' => 'TAT-R01',
                'category' => 'ringan',
                'name' => 'Terlambat Masuk Sekolah (Setelah Pukul 07.00 WIB)',
                'points_deduction' => 5,
                'recommended_action' => 'Teguran lisan & pencatatan digital di meja gerbang',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-R02',
                'category' => 'ringan',
                'name' => 'Tidak Memakai Atribut Seragam Lengkap (Dasi, Topi, Sabuk, atau Kaos Kaki)',
                'points_deduction' => 5,
                'recommended_action' => 'Pembinaan kerapian oleh guru piket / wali kelas',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-R03',
                'category' => 'ringan',
                'name' => 'Membuang Sampah Sembarangan di Lingkungan Sekolah',
                'points_deduction' => 5,
                'recommended_action' => 'Operasi semut dan edukasi kebersihan lingkungan',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-R04',
                'category' => 'ringan',
                'name' => 'Tidak Mengikuti Piket Kebersihan Kelas yang Telah Dijadwalkan',
                'points_deduction' => 5,
                'recommended_action' => 'Melaksanakan piket pengganti pada hari berikutnya',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-R05',
                'category' => 'ringan',
                'name' => 'Makan atau Minum di Dalam Kelas Saat Jam KBM Berlangsung',
                'points_deduction' => 5,
                'recommended_action' => 'Peringatan lisan oleh guru pengajar',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-R06',
                'category' => 'ringan',
                'name' => 'Berbicara Kasar / Mengejek Teman Sebaya',
                'points_deduction' => 10,
                'recommended_action' => 'Nasihat budi pekerti dan saling bermaafan',
                'is_active' => true,
            ],

            // Kategori Sedang (Poin 15 - 25)
            [
                'code' => 'TAT-S01',
                'category' => 'sedang',
                'name' => 'Meninggalkan Lingkungan Sekolah Tanpa Izin (Bolos Sekolah/Jam Pelajaran)',
                'points_deduction' => 15,
                'recommended_action' => 'Pemanggilan orang tua murid & bimbingan guru BK/Wali Kelas',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-S02',
                'category' => 'sedang',
                'name' => 'Mengoperasikan HP / Bermain Game Saat Jam Pelajaran Tanpa Instruksi Guru',
                'points_deduction' => 15,
                'recommended_action' => 'Penitipan perangkat di ruang guru hingga jam pulang sekolah',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-S03',
                'category' => 'sedang',
                'name' => 'Mencoret-coret Meja, Dinding, atau Sarana Prasarana Sekolah',
                'points_deduction' => 20,
                'recommended_action' => 'Tugas mandiri membersihkan fasilitas yang dikotori',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-S04',
                'category' => 'sedang',
                'name' => 'Membawa Benda Tajam, Petasan, atau Benda Berbahaya yang Tidak Terkait KBM',
                'points_deduction' => 25,
                'recommended_action' => 'Penyitaan barang & pemanggilan orang tua oleh pihak kesiswaan',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-S05',
                'category' => 'sedang',
                'name' => 'Bersikap Tidak Sopan atau Membantah Guru / Tenaga Kependidikan',
                'points_deduction' => 25,
                'recommended_action' => 'Peringatan tertulis dan pembinaan khusus Kepala Sekolah',
                'is_active' => true,
            ],

            // Kategori Berat (Poin 35 - 50)
            [
                'code' => 'TAT-B01',
                'category' => 'berat',
                'name' => 'Berkelahi / Terlibat Pertikaian Fisik di Lingkungan Sekolah',
                'points_deduction' => 35,
                'recommended_action' => 'Penerbitan Surat Peringatan 1 (SP-1) & mediasi kedua orang tua',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-B02',
                'category' => 'berat',
                'name' => 'Melakukan Tindak Perundungan (Bullying) Fisik, Verbal, atau Psikologis',
                'points_deduction' => 40,
                'recommended_action' => 'Penerbitan Surat Peringatan 2 (SP-2) & pendampingan psikososial intensif',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-B03',
                'category' => 'berat',
                'name' => 'Mengambil Barang atau Uang Milik Orang Lain Tanpa Izin (Mencuri)',
                'points_deduction' => 40,
                'recommended_action' => 'Pengembalian barang bukti, konseling moral & pemanggilan wali murid',
                'is_active' => true,
            ],
            [
                'code' => 'TAT-B04',
                'category' => 'berat',
                'name' => 'Merusak Fasilitas Sekolah Secara Sengaja (Kaca, Komputer, Fasilitas Sanitasi)',
                'points_deduction' => 50,
                'recommended_action' => 'Penerbitan Surat Peringatan 3 (SP-3), penggantian fasilitas & skorsing terbimbing',
                'is_active' => true,
            ],
        ];

        foreach ($rules as $rule) {
            DisciplineRule::updateOrCreate(
                ['code' => $rule['code']],
                $rule
            );
        }
    }
}
