<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Medicine;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',   
        'medicine_id',
        'quantity',
        'price_each',
        'total_price',
        'order_number',
    ];

    protected $casts = [
        'price_each' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    /**
     * Relasi ke model Medicine
     */
    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    /**
     * Relasi ke model User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
