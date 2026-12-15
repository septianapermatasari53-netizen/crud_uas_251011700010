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
            $this->gambar === null => asset('images/pet-placeholder.svg'),
            str_starts_with($this->gambar, 'images/pets/') => asset($this->gambar),
            default => asset('storage/'.$this->gambar),
        });
    }
}
