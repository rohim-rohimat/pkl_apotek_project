<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;


    // Kolom yang boleh diisi
    protected $fillable = [
        'pharmacy_name',
        'license_no',
        'address',
        'phone',
    ];
}
