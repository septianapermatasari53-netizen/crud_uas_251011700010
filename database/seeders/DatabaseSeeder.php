<?php

namespace Database\Seeders;

use App\Models\Hewan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'username' => config('admin.username'),
                'password' => config('admin.password'),
            ],
        );

        $hewans = [
            [
                'nama_hewan' => 'Milo',
                'jenis' => 'Mamalia',
                'usia' => 3,
                'pemilik' => 'Nadia Putri',
                'ras_spesies' => 'Kucing Persia',
                'gambar' => null,
            ],
            [
                'nama_hewan' => 'Oki',
                'jenis' => 'Aves',
                'usia' => 2,
                'pemilik' => 'Rafi Pratama',
                'ras_spesies' => 'Burung Lovebird',
                'gambar' => null,
            ],
            [
                'nama_hewan' => 'Bobby',
                'jenis' => 'Mamalia',
                'usia' => 4,
                'pemilik' => 'Dina Lestari',
                'ras_spesies' => 'Anjing Beagle',
                'gambar' => null,
            ],
            [
                'nama_hewan' => 'wana',
                'jenis' => 'Ikan',
                'usia' => 2,
                'pemilik' => 'Alfan',
                'ras_spesies' => 'ikan arwana',
                'gambar' => null,
            ],
            [
                'nama_hewan' => 'Luna',
                'jenis' => 'Mamalia',
                'usia' => 2,
                'pemilik' => 'Siti Rahma',
                'ras_spesies' => 'Kucing Anggora',
                'gambar' => 'images/pets/luna-turkish-angora.jpg',
            ],
            [
                'nama_hewan' => 'Kiko',
                'jenis' => 'Mamalia',
                'usia' => 1,
                'pemilik' => 'Dimas Saputra',
                'ras_spesies' => 'Kelinci Holland Lop',
                'gambar' => 'images/pets/kiko-holland-lop.jpg',
            ],
            [
                'nama_hewan' => 'Coco',
                'jenis' => 'Mamalia',
                'usia' => 1,
                'pemilik' => 'Putri Amelia',
                'ras_spesies' => 'Hamster Syrian',
                'gambar' => 'images/pets/coco-syrian-hamster.jpg',
            ],
            [
                'nama_hewan' => 'Nala',
                'jenis' => 'Reptil',
                'usia' => 5,
                'pemilik' => 'Rizky Ramadhan',
                'ras_spesies' => 'Kura-kura Brazil',
                'gambar' => 'images/pets/nala-red-eared-slider.jpg',
            ],
            [
                'nama_hewan' => 'Rio',
                'jenis' => 'Ikan',
                'usia' => 1,
                'pemilik' => 'Farhan Akbar',
                'ras_spesies' => 'Ikan Cupang Halfmoon',
                'gambar' => 'images/pets/rio-betta.jpg',
            ],
            [
                'nama_hewan' => 'Cici',
                'jenis' => 'Aves',
                'usia' => 2,
                'pemilik' => 'Maya Anggraini',
                'ras_spesies' => 'Burung Parkit',
                'gambar' => 'images/pets/cici-budgerigar.jpg',
            ],
        ];

        foreach ($hewans as $hewan) {
            $record = Hewan::firstOrCreate(
                ['nama_hewan' => $hewan['nama_hewan']],
                $hewan,
            );

            if ($record->gambar === null && $hewan['gambar'] !== null) {
                $record->update(['gambar' => $hewan['gambar']]);
            }
        }
    }
}
