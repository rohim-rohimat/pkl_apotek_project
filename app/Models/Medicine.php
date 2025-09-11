<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'stock',
        'price',
        'minimum_stock'
    ];

    public function reduceStock($amount)
    {
        if ($this->stock >= $amount) {
            $this->decrement('stock', $amount);
            return true;
        }

        return false;
    }

    protected $casts = [
        'price' => 'decimal:2'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}