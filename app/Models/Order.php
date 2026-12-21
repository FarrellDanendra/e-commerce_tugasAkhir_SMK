<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'name',
        'address',
        'phone',
        'subtotal',
        'admin_fee',
        'service_fee',
        'tax',
        'total',
        'cash_id',
        'proof_of_payment',
        'status'
    ];

    public function cash()
    {
        return $this->belongsTo(Cash::class);
    }
    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Payment
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)->withPivot('quantity');
    }



}
