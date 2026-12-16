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
                'gambar' => 'images/pets/milo-persia.jpg',
            ],
            [
                'nama_hewan' => 'Oki',
                'jenis' => 'Aves',
                'usia' => 2,
                'pemilik' => 'Rafi Pratama',
                'ras_spesies' => 'Burung Lovebird',
                'gambar' => 'images/pets/oki-lovebird.jpg',
            ],
            [
                'nama_hewan' => 'Bobby',
                'jenis' => 'Mamalia',
                'usia' => 4,
                'pemilik' => 'Dina Lestari',
                'ras_spesies' => 'Anjing Beagle',
                'gambar' => 'images/pets/bobby-beagle.png',
            ],
            [
                'nama_hewan' => 'wana',
                'jenis' => 'Ikan',
                'usia' => 2,
                'pemilik' => 'Alfan',
                'ras_spesies' => 'ikan arwana',
                'gambar' => 'images/pets/wana-arwana.jpg',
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

            $oldLocalPhotos = [
                'Milo' => 'hewan/CjF5BzQkJhYPNPsR7w7jbrZXqdaDpgtonQWF8CzW.jpg',
                'Oki' => 'hewan/tf0umALbdTwZa0qdj0fwCYrSzwljw8uEiBCFfJLP.jpg',
                'Bobby' => 'hewan/memCvhCQUIMVjpY4Xg2bzDxtt29WgiuHIW9I0DwZ.png',
                'wana' => 'hewan/vvWenfDD7hMC7Q8b8IIYS45s8phCE7P759qxc6mU.jpg',
            ];
            $brokenExternalPhotos = [
                'Milo' => 'https://images.unsplash.com/photo-1573865526739-10659fec78a5?auto=format&fit=crop&w=800&q=80',
                'Oki' => 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?auto=format&fit=crop&w=800&q=80',
                'Bobby' => 'https://images.unsplash.com/photo-1558788353-f76d92427f16?auto=format&fit=crop&w=800&q=80',
                'wana' => 'https://images.unsplash.com/photo-1524704654690-b56c05c78a00?auto=format&fit=crop&w=800&q=80',
            ];

            $shouldUseSeedPhoto = $record->gambar === null
                || ($oldLocalPhotos[$hewan['nama_hewan']] ?? null) === $record->gambar
                || ($brokenExternalPhotos[$hewan['nama_hewan']] ?? null) === $record->gambar;

            if ($shouldUseSeedPhoto && $hewan['gambar'] !== null) {
                $record->update(['gambar' => $hewan['gambar']]);
            }
        }
    }
}
