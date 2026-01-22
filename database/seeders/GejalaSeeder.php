<?php

namespace Database\Seeders;

use App\Models\Gejala;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GejalaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gejalas = [
            ['kode' => 'G01', 'nama' => 'Bercak coklat kehitaman pada buah'],
            ['kode' => 'G02', 'nama' => 'Spora membentuk lingkaran pada permukaan buah'],
            ['kode' => 'G03', 'nama' => 'Buah membusuk dan gugur'],
            ['kode' => 'G04', 'nama' => 'Bercak bulat kecil pada daun'],
            ['kode' => 'G05', 'nama' => 'Pusat bercak pucat atau putih'],
            ['kode' => 'G06', 'nama' => 'Tepi bercak berwarna gelap'],
            ['kode' => 'G07', 'nama' => 'Bercak berkembang menjadi lubang pada daun'],
            ['kode' => 'G08', 'nama' => 'Buah membusuk lembek dan berlendir'],
            ['kode' => 'G09', 'nama' => 'Warna buah berubah coklat kehitaman'],
            ['kode' => 'G10', 'nama' => 'Bercak berair pada daun'],
            ['kode' => 'G11', 'nama' => 'Bercak berubah menjadi hitam dan nekrotik'],
            ['kode' => 'G12', 'nama' => 'Halo kuning di sekitar bercak'],
            ['kode' => 'G13', 'nama' => 'Bercak muncul juga pada buah dan batang'],
            ['kode' => 'G14', 'nama' => 'Daun tetap hijau tetapi tanaman layu mendadak'],
            ['kode' => 'G15', 'nama' => 'Batang bagian bawah berwarna hitam'],
            ['kode' => 'G16', 'nama' => 'Daun berwarna kuning'],
            ['kode' => 'G17', 'nama' => 'Daun keriting'],
            ['kode' => 'G18', 'nama' => 'Tulang daun menonjol'],
            ['kode' => 'G19', 'nama' => 'Ukuran daun mengecil'],
            ['kode' => 'G20', 'nama' => 'Tanaman tumbuh kerdil'],
            ['kode' => 'G21', 'nama' => 'Daun muda keriting'],
            ['kode' => 'G22', 'nama' => 'Bunga atau buah rontok'],
            ['kode' => 'G23', 'nama' => 'Buah berubah warna menjadi kehitaman'],
            ['kode' => 'G24', 'nama' => 'Daun belang hijau muda dan tua'],
            ['kode' => 'G25', 'nama' => 'Pertumbuhan tanaman terhambat'],
            ['kode' => 'G26', 'nama' => 'Daun bagian bawah menguning'],
            ['kode' => 'G27', 'nama' => 'Batang dalam menghitam'],
            ['kode' => 'G28', 'nama' => 'Tanaman layu secara perlahan'],
            ['kode' => 'G29', 'nama' => 'Daun rontok'],
            ['kode' => 'G30', 'nama' => 'Jaringan batang bagian dalam berwarna kuning atau hitam'],
        ];

        foreach ($gejalas as $gejala) {
            Gejala::create($gejala);
        }
    }
}
