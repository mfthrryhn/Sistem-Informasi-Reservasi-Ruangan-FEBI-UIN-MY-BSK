<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@febi.uinmybsk.ac.id'],
            [
                'name' => 'Administrator FEBI',
                'nim_nip' => '198001012005011001',
                'program_studi' => 'Dosen / Tendik',
                'phone' => '081150001001',
                'password' => 'FebiAdmin2026',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $photos = config('ruangan.room_photos');

        $rooms = [
            [
                'name' => 'Aula Utama FEBI',
                'code' => 'AULA-01',
                'location' => 'Gedung A · Lantai 1',
                'capacity' => 200,
                'facilities' => ['AC', 'Sound System', 'Proyektor', 'Panggung', 'Mikrofon', 'WiFi'],
                'description' => 'Aula utama dengan kapasitas besar, cocok untuk kuliah umum, seminar nasional, wisuda, dan kegiatan fakultas berskala besar.',
                'photo' => $photos[2],
            ],
            [
                'name' => 'Ruang Rapat Dekan',
                'code' => 'RPD-01',
                'location' => 'Gedung A · Lantai 2',
                'capacity' => 20,
                'facilities' => ['AC', 'Smart TV', 'Meja Rapat', 'Whiteboard', 'WiFi', 'Video Conference'],
                'description' => 'Ruang rapat eksekutif dengan fasilitas video conference untuk rapat pimpinan, sidang, dan koordinasi program studi.',
                'photo' => $photos[1],
            ],
            [
                'name' => 'Ruang Seminar FEBI',
                'code' => 'SEM-01',
                'location' => 'Gedung B · Lantai 1',
                'capacity' => 60,
                'facilities' => ['AC', 'Proyektor', 'Sound System', 'Whiteboard', 'WiFi', 'Podium'],
                'description' => 'Ruang seminar berkapasitas 60 orang dengan tata letak fleksibel, ideal untuk seminar, workshop, dan presentasi akademik.',
                'photo' => $photos[5],
            ],
            [
                'name' => 'Laboratorium Komputer 1',
                'code' => 'LAB-01',
                'location' => 'Gedung B · Lantai 2',
                'capacity' => 40,
                'facilities' => ['AC', 'Komputer', 'Proyektor', 'WiFi', 'Whiteboard', 'Kursi Ergonomis'],
                'description' => 'Laboratorium komputer dengan 40 unit PC siap pakai untuk praktikum, pelatihan aplikasi, dan ujian berbasis komputer.',
                'photo' => $photos[3],
            ],
            [
                'name' => 'Ruang Kelas B.101',
                'code' => 'RKB-101',
                'location' => 'Gedung B · Lantai 1',
                'capacity' => 45,
                'facilities' => ['AC', 'Proyektor', 'Whiteboard', 'WiFi', 'Dispenser'],
                'description' => 'Ruang kelas modern dengan pencahayaan alami, nyaman untuk perkuliahan, diskusi kelompok, dan bimbingan tugas akhir.',
                'photo' => $photos[4],
            ],
            [
                'name' => 'Ruang Sidang Skripsi',
                'code' => 'RSD-01',
                'location' => 'Gedung A · Lantai 3',
                'capacity' => 15,
                'facilities' => ['AC', 'Smart TV', 'Meja Rapat', 'Whiteboard', 'WiFi'],
                'description' => 'Ruang khusus untuk sidang proposal dan sidang skripsi dengan suasana tenang serta perangkat presentasi lengkap.',
                'photo' => $photos[0],
            ],
            [
                'name' => 'Ruang Diskusi Mahasiswa',
                'code' => 'RDM-01',
                'location' => 'Gedung C · Lantai 1',
                'capacity' => 25,
                'facilities' => ['AC', 'Smart TV', 'Meja Rapat', 'Whiteboard', 'WiFi', 'Dispenser'],
                'description' => 'Ruang kolaboratif untuk diskusi kelompok, rapat organisasi mahasiswa, dan belajar bersama dengan suasana santai.',
                'photo' => $photos[1],
            ],
            [
                'name' => 'Auditorium Mini FEBI',
                'code' => 'AUD-01',
                'location' => 'Gedung C · Lantai 2',
                'capacity' => 100,
                'facilities' => ['AC', 'Proyektor', 'Sound System', 'Panggung', 'Mikrofon', 'WiFi'],
                'description' => 'Auditorium mini dengan kapasitas 100 orang untuk talkshow, sosialisasi, dan kegiatan kemahasiswaan.',
                'photo' => $photos[5],
            ],
        ];

        foreach ($rooms as $data) {
            Room::firstOrCreate(['code' => $data['code']], $data);
        }

        $this->command->info('Data awal berhasil dibuat: 8 ruangan dan 1 akun administrator.');
        $this->command->info('Admin : '.$admin->email.' / FebiAdmin2026');
        $this->command->info('Belum ada akun pendaftar maupun reservasi contoh.');
    }
}
