<?php

namespace Database\Seeders;

use App\Models\Extracurricular;
use App\Models\User;
use Illuminate\Database\Seeder;

class ExtracurricularSeeder extends Seeder
{
    public function run(): void
    {
        $teacher1 = User::where('role', 'guru/walikelas')->first();
        $teacherPai = User::where('name', 'like', '%S.Pd.I%')->orWhere('role', 'guru/walikelas')->skip(1)->first() ?? $teacher1;

        $programs = [
            [
                'code'                => 'EKS-PRAMUKA',
                'name'                => 'Praja Muda Karana (Pramuka Penggalang & Siaga)',
                'category'            => 'Kepramukaan & Kepemimpinan',
                'instructor_name'     => $teacher1 ? $teacher1->name : 'NUR \'AINI, S. Pd.',
                'instructor_phone'    => $teacher1?->phone ?? '081234567891',
                'schedule_day'        => 'Jumat',
                'schedule_time_start' => '13:30',
                'schedule_time_end'   => '15:30',
                'location'            => 'Halaman Utama SDN Kebonagung',
                'quota'               => 120,
                'target_grade_min'    => 3,
                'target_grade_max'    => 6,
                'is_active'           => true,
                'description'         => 'Pendidikan kepanduan, kedisiplinan, kemandirian, morse, semaphore, tali temali, dan penjelajahan alam.',
            ],
            [
                'code'                => 'EKS-TARI',
                'name'                => 'Seni Tari Tradisional & Kreasi Pasuruan',
                'category'            => 'Seni & Budaya',
                'instructor_name'     => 'Ibu Maya Sekar Arum (Sanggar Tari Pasuruan)',
                'instructor_phone'    => '085712345678',
                'schedule_day'        => 'Selasa',
                'schedule_time_start' => '14:30',
                'schedule_time_end'   => '16:30',
                'location'            => 'Aula Serbaguna SDN Kebonagung',
                'quota'               => 35,
                'target_grade_min'    => 1,
                'target_grade_max'    => 6,
                'is_active'           => true,
                'description'         => 'Pelestarian seni tari daerah khas Pasuruan, keluwesan gerak, dan persiapan festival FLS2N.',
            ],
            [
                'code'                => 'EKS-BANJARI',
                'name'                => 'Seni Hadrah & Sholawat Al-Banjari',
                'category'            => 'Keagamaan',
                'instructor_name'     => $teacherPai ? $teacherPai->name : 'Ust. Muhammad Sholeh, S.Pd.I',
                'instructor_phone'    => $teacherPai?->phone ?? '082198765432',
                'schedule_day'        => 'Kamis',
                'schedule_time_start' => '14:00',
                'schedule_time_end'   => '16:00',
                'location'            => 'Musholla UPTD SDN Kebonagung',
                'quota'               => 40,
                'target_grade_min'    => 3,
                'target_grade_max'    => 6,
                'is_active'           => true,
                'description'         => 'Pembinaan seni musik rebana al-banjari, vokal sholawat, dan penguatan karakter religius.',
            ],
            [
                'code'                => 'EKS-FUTSAL',
                'name'                => 'Futsal & Sepak Bola Mini Binaan',
                'category'            => 'Olahraga',
                'instructor_name'     => 'Coach Hendra Wijaya (Pelatih Lisensi PSSI)',
                'instructor_phone'    => '081345678901',
                'schedule_day'        => 'Rabu',
                'schedule_time_start' => '15:00',
                'schedule_time_end'   => '17:00',
                'location'            => 'Lapangan Olahraga Kebonagung',
                'quota'               => 45,
                'target_grade_min'    => 3,
                'target_grade_max'    => 6,
                'is_active'           => true,
                'description'         => 'Pelatihan fisik motorik, teknik dasar passing, dribbling, strategi permainan, dan persiapan O2SN.',
            ],
            [
                'code'                => 'EKS-DRUMBAND',
                'name'                => 'Drum Band Gema Kebonagung',
                'category'            => 'Seni & Budaya',
                'instructor_name'     => 'Kak Dimas Triyono (Pelatih Eksternal PDBI)',
                'instructor_phone'    => '081298761234',
                'schedule_day'        => 'Sabtu',
                'schedule_time_start' => '14:00',
                'schedule_time_end'   => '16:30',
                'location'            => 'Halaman Terbuka Sekolah',
                'quota'               => 60,
                'target_grade_min'    => 3,
                'target_grade_max'    => 6,
                'is_active'           => true,
                'description'         => 'Harmonisasi musik perkusi, belira, snare, bass drum, colorguard, serta baris-berbaris tempo.',
            ],
            [
                'code'                => 'EKS-PMR',
                'name'                => 'PMR Mula & Dokter Kecil UKS',
                'category'            => 'Sains & Keterampilan',
                'instructor_name'     => 'Kak Rina Handayani, A.Md.Keb (Fasilitator PMI)',
                'instructor_phone'    => '082211223344',
                'schedule_day'        => 'Senin',
                'schedule_time_start' => '14:30',
                'schedule_time_end'   => '16:00',
                'location'            => 'Ruang UKS SDN Kebonagung',
                'quota'               => 30,
                'target_grade_min'    => 4,
                'target_grade_max'    => 6,
                'is_active'           => true,
                'description'         => 'Pertolongan pertama pada kecelakaan (P3K), pola hidup bersih dan sehat (PHBS), serta tanggap darurat bencana.',
            ],
        ];

        foreach ($programs as $prog) {
            Extracurricular::updateOrCreate(['code' => $prog['code']], $prog);
        }
    }
}
