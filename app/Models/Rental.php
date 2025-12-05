<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jacket_id',
        'rental_date',
        'return_date',
        'total_price',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'rental_date' => 'date',
            'return_date' => 'date',
            'total_price' => 'decimal:2',
        ];
    }

    /**
     * Get the user that owns this rental
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the jacket that is rented
     */
    public function jacket()
    {
        return $this->belongsTo(Jacket::class);
    }
}
