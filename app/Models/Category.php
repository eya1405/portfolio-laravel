<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
 protected $fillable = ['name', 'slug'];

    /**
     * Une catégorie a PLUSIEURS produits (HasMany).
     * Cela permet : $category->products pour obtenir tous ses produits.
     */
    public function products(): HasMany
    {
        return $this->hasMany(related: Product::class);
    }
}
