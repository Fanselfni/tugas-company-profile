<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $fillable = ['title', 'description', 'source', 'author', 'published_at', 'image'];

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return asset((str_starts_with($this->image, 'upload/') ? 'storage/' : 'images/').$this->image);
    }
}
