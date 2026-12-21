<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cash extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_method',
        'nomor_rek',
        'atas_nama',
        'image',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
