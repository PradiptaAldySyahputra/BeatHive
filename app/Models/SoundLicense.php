<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SoundLicense extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'type', 'description', 'price', 
        'features', 'sort_order'
    ];

    protected $casts = [
        'price'      => 'decimal:2',
        'features'   => 'array', // Otomatis convert JSON DB <-> Array PHP
        'sort_order' => 'integer',
    ];

    // Helper format harga Rp
    public function getPriceFormattedAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}