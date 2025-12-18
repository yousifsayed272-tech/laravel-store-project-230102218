<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // لازم تضيف الحقول اللي عايز تعمل لها Mass Assignment
    protected $fillable = [
        'user_id',
        'product_id',
        'status',
    ];

    // علاقات optional
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}