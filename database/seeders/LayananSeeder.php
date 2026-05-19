<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;

class LayananSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'judul' => 'KELAHIRAN',
                'slug' => 'kelahiran',
                'gambar' => 'asset/image/akta kelahiran.png',
                'foto_detail' => null // Awalnya kosong, nanti diisi lewat admin
            ],
            [
                'judul' => 'KEMATIAN',
                'slug' => 'kematian',
                'gambar' => 'asset/image/akta kematian.png',
                'foto_detail' => null
            ],
            [
                'judul' => 'PERKAWINAN',
                'slug' => 'perkawinan',
                'gambar' => 'asset/image/akta perkawinan.png',
                'foto_detail' => null
            ],
            [
                'judul' => 'PERCERAIAN',
                'slug' => 'perceraian',
                'gambar' =>'asset/image/akta perceraian.png',
                'foto_detail' => null
            ],
            [
                'judul' => 'PINDAH KELUAR',
                'slug' => 'pindah keluar',
                'gambar' => 'asset/image/pindah keluar.png',
                'foto_detail' => null
            ],
            [
                'judul' => 'PINDAH MASUK',
                'slug' => 'pindah masuk',
                'gambar' => 'asset/image/pindah datang.png',
                'foto_detail' => null
            ],
            [
                'judul' => 'UBAH DATA',
                'slug' => 'ubah data',
                'gambar' => 'asset/image/ubah data.png',
                'foto_detail' => null
            ],
            [
                'judul' => 'KTP EL',
                'slug' => 'ktp el',
                'gambar' => 'asset/image/ ktp el.png',
                'foto_detail' => null
            ],
           
        ];

        foreach ($data as $item) {
            Layanan::create($item);
        }
    }
}