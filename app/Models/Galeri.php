<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'galeris';

    protected $fillable = ['title', 'description', 'image'];

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return asset((str_starts_with($this->image, 'upload/') ? 'storage/' : 'images/').$this->image);
    }
}
