<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem; // Import OrderItem

class Order extends Model
{
    use HasFactory;
    protected $table = 'orders';
    protected $fillable = [
        'user_id', 'fname', 'lname', 'email', 'phone', 'address1', 'address2',
        'city', 'state', 'country', 'pincode', 'total_price', 'status', 'message', 'tracking_no'
    ];

    // Relation: One Order has Many Items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
