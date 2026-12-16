<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama_hewan', 'jenis', 'usia', 'pemilik', 'ras_spesies', 'gambar'])]
class Hewan extends Model
{
    protected $table = 'hewans';

    protected function gambarUrl(): Attribute
    {
        return Attribute::get(fn (): string => match (true) {
            blank($this->gambar) => asset('images/pet-placeholder.svg'),
            $this->gambar === 'https://images.unsplash.com/photo-1573865526739-10659fec78a5?auto=format&fit=crop&w=800&q=80' => asset('images/pets/milo-persia.jpg'),
            $this->gambar === 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?auto=format&fit=crop&w=800&q=80' => asset('images/pets/oki-lovebird.jpg'),
            $this->gambar === 'https://images.unsplash.com/photo-1558788353-f76d92427f16?auto=format&fit=crop&w=800&q=80' => asset('images/pets/bobby-beagle.png'),
            $this->gambar === 'https://images.unsplash.com/photo-1524704654690-b56c05c78a00?auto=format&fit=crop&w=800&q=80' => asset('images/pets/wana-arwana.jpg'),
            str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://') => $this->gambar,
            str_starts_with($this->gambar, 'images/pets/') => asset($this->gambar),
            default => asset('storage/'.$this->gambar),
        });
    }
}
