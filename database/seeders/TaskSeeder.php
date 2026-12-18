<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@mail.com')->first();
        $admin = User::where('email', 'admin@mail.com')->first();

        if ($user) {
            $userTasks = [
                [
                    'judul' => 'Laporan Praktikum Pemrograman Web Modul 5',
                    'deskripsi' => 'Menyusun laporan implementasi autentikasi dan middleware pada Laravel 12 lengkap dengan tangkapan layar hasil pengujian.',
                    'prioritas' => 'tinggi',
                    'tenggat' => now()->addDays(2)->toDateString(),
                    'selesai' => false,
                ],
                [
                    'judul' => 'Desain ERD dan Normalisasi Basis Data',
                    'deskripsi' => 'Membuat Entity Relationship Diagram hingga bentuk normal ketiga (3NF) untuk studi kasus sistem akademik.',
                    'prioritas' => 'tinggi',
                    'tenggat' => now()->addDays(4)->toDateString(),
                    'selesai' => false,
                ],
                [
                    'judul' => 'Implementasi Binary Search Tree di C++',
                    'deskripsi' => 'Menulis program struktur data BST beserta fungsi insert, delete, dan traversal pre-order, in-order, post-order.',
                    'prioritas' => 'sedang',
                    'tenggat' => now()->subDays(1)->toDateString(),
                    'selesai' => true,
                ],
                [
                    'judul' => 'Presentasi Kelompok Rekayasa Perangkat Lunak',
                    'deskripsi' => 'Menyiapkan slide presentasi tentang analisis kebutuhan fungsional dan non-fungsional serta diagram use case.',
                    'prioritas' => 'tinggi',
                    'tenggat' => now()->addDays(1)->toDateString(),
                    'selesai' => false,
                ],
                [
                    'judul' => 'Simulasi Subnetting IPv4 Jaringan Komputer',
                    'deskripsi' => 'Mengerjakan soal latihan pembagian subnet VLSM menggunakan Cisco Packet Tracer.',
                    'prioritas' => 'sedang',
                    'tenggat' => now()->subDays(3)->toDateString(),
                    'selesai' => true,
                ],
                [
                    'judul' => 'Ringkasan Jurnal Penjadwalan CPU Sistem Operasi',
                    'deskripsi' => 'Merangkum perbandingan algoritma Round Robin, Shortest Job First, dan Priority Scheduling.',
                    'prioritas' => 'rendah',
                    'tenggat' => now()->addDays(7)->toDateString(),
                    'selesai' => false,
                ],
                [
                    'judul' => 'Eksperimen Klasifikasi Naive Bayes dengan Python',
                    'deskripsi' => 'Melatih model klasifikasi sederhana menggunakan dataset iris dan mengevaluasi akurasinya.',
                    'prioritas' => 'sedang',
                    'tenggat' => now()->addDays(5)->toDateString(),
                    'selesai' => true,
                ],
                [
                    'judul' => 'Evaluasi Heuristik Antarmuka Aplikasi Mobile',
                    'deskripsi' => 'Melakukan penilaian usability berdasarkan 10 prinsip Nielsen pada prototipe aplikasi kampus.',
                    'prioritas' => 'rendah',
                    'tenggat' => now()->addDays(10)->toDateString(),
                    'selesai' => false,
                ],
            ];

            foreach ($userTasks as $task) {
                Task::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'judul' => $task['judul'],
                    ],
                    $task
                );
            }
        }

        if ($admin) {
            $adminTasks = [
                [
                    'judul' => 'Verifikasi Akun Mahasiswa Baru',
                    'deskripsi' => 'Memeriksa daftar pengguna yang baru mendaftar pada aplikasi TugasKu.',
                    'prioritas' => 'tinggi',
                    'tenggat' => now()->addDays(1)->toDateString(),
                    'selesai' => false,
                ],
                [
                    'judul' => 'Audit Keamanan dan Backup Basis Data Mingguan',
                    'deskripsi' => 'Melakukan ekspor cadangan database MySQL todolist_capstone serta memeriksa log akses.',
                    'prioritas' => 'sedang',
                    'tenggat' => now()->addDays(3)->toDateString(),
                    'selesai' => true,
                ],
                [
                    'judul' => 'Pembaruan Panduan Pengguna TugasKu',
                    'deskripsi' => 'Menambahkan dokumentasi penggunaan fitur filter prioritas dan tenggat waktu.',
                    'prioritas' => 'rendah',
                    'tenggat' => now()->addDays(6)->toDateString(),
                    'selesai' => false,
                ],
            ];

            foreach ($adminTasks as $task) {
                Task::updateOrCreate(
                    [
                        'user_id' => $admin->id,
                        'judul' => $task['judul'],
                    ],
                    $task
                );
            }
        }
    }
}
