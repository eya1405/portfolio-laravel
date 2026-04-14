<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
   protected $fillable = ['category_id', 'title', 'description', 'image'];

    /**
     * Un produit APPARTIENT à une catégorie (BelongsTo).
     * Permet : $product->category->name
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(related: Category::class);
    }
}
