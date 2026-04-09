<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 
        'name', 
        'description', 
        'price', 
        'stock', 
        'image_url', 
        'specs', 
        'is_active'
    ];

    // Esto convierte el JSON de la base de datos en un array de PHP automáticamente
    protected $casts = [
        'specs' => 'array',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class);
    }
}