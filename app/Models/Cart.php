<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $table = 'carts';
    protected $fillable = [
        'user_id',
        'prod_id',
        'prod_qty',
    ];

    // প্রোডাক্টের বিস্তারিত জানার জন্য রিলেশন
    public function products()
    {
        return $this->belongsTo(Product::class, 'prod_id', 'id');
    }
}
