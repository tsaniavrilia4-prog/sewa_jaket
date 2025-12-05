<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jacket extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'size',
        'color',
        'stock',
        'rental_price',
        'photo',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'rental_price' => 'decimal:2',
        ];
    }

    /**
     * Get all rentals for this jacket
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}
