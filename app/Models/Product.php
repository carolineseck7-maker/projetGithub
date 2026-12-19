<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = ['nom', 'description', 'photo', 'categorie_id'];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categorie_id');
    }

    /**
     * URL utilisable dans <img src="...">.
     * Accepte une URL complète ou un chemin du disque "public".
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        return Str::startsWith($this->photo, ['http://', 'https://'])
            ? $this->photo
            : asset('storage/'.$this->photo);
    }
}
