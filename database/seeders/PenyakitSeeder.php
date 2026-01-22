<?php

namespace Database\Seeders;

use App\Models\Gejala;
use App\Models\Penyakit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PenyakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'penyakit' => [
                    'kode' => 'P01',
                    'nama' => 'Antraknosa',
                    'solusi' => 'Aplikasi fungisida berbahan aktif mankozeb atau klorotalonil. Buang buah yang terinfeksi.'
                ],
                'gejala_kodes' => ['G01', 'G02', 'G03']
            ],
            [
                'penyakit' => [
                    'kode' => 'P02',
                    'nama' => 'Bercak Daun',
                    'solusi' => 'Semprot fungisida sistemik. Pangkas daun yang terinfeksi dan atur jarak tanam.'
                ],
                'gejala_kodes' => ['G04', 'G05', 'G06', 'G07']
            ],
            [
                'penyakit' => [
                    'kode' => 'P03',
                    'nama' => 'Busuk Buah (Phytophthora)',
                    'solusi' => 'Gunakan fungisida metalaksil. Perbaiki drainase dan hindari genangan air.'
                ],
                'gejala_kodes' => ['G08', 'G09', 'G02']
            ],
            [
                'penyakit' => [
                    'kode' => 'P04',
                    'nama' => 'Bercak Bakteri',
                    'solusi' => 'Aplikasi bakterisida tembaga. Hindari penyiraman dari atas dan atur sirkulasi udara.'
                ],
                'gejala_kodes' => ['G10', 'G11', 'G12', 'G13']
            ],
            [
                'penyakit' => [
                    'kode' => 'P05',
                    'nama' => 'Layu Bakteri',
                    'solusi' => 'Cabut dan musnahkan tanaman terinfeksi. Rotasi tanaman dan sanitasi lahan.'
                ],
                'gejala_kodes' => ['G14', 'G15']
            ],
            [
                'penyakit' => [
                    'kode' => 'P06',
                    'nama' => 'Virus Kuning (Gemini/ChiLCV)',
                    'solusi' => 'Kendalikan vektor (kutu kebul) dengan insektisida. Cabut tanaman terinfeksi.'
                ],
                'gejala_kodes' => ['G16', 'G17', 'G18', 'G19', 'G20']
            ],
            [
                'penyakit' => [
                    'kode' => 'P07',
                    'nama' => 'Thrips (Scirtothrips dorsalis)',
                    'solusi' => 'Aplikasi insektisida abamektin atau spinosad. Pasang perangkap kuning.'
                ],
                'gejala_kodes' => ['G21', 'G22', 'G23']
            ],
            [
                'penyakit' => [
                    'kode' => 'P08',
                    'nama' => 'Virus Mosaik (CMV)',
                    'solusi' => 'Kendalikan vektor kutu daun. Cabut dan musnahkan tanaman terinfeksi.'
                ],
                'gejala_kodes' => ['G24', 'G25']
            ],
            [
                'penyakit' => [
                    'kode' => 'P09',
                    'nama' => 'Layu Fusarium',
                    'solusi' => 'Gunakan varietas tahan. Aplikasi fungisida trichoderma dan perbaiki drainase tanah.'
                ],
                'gejala_kodes' => ['G26', 'G27', 'G28']
            ],
            [
                'penyakit' => [
                    'kode' => 'P10',
                    'nama' => 'Layu Verticillium',
                    'solusi' => 'Rotasi tanaman dengan non-solanaceae. Solarisasi tanah dan gunakan mulsa plastik.'
                ],
                'gejala_kodes' => ['G29', 'G30']
            ],
        ];

        foreach ($data as $item) {
            $penyakit = Penyakit::create($item['penyakit']);

            // Attach gejalas
            $gejalaIds = Gejala::whereIn('kode', $item['gejala_kodes'])->pluck('id');
            $penyakit->gejalas()->attach($gejalaIds);
        }
    }
}
