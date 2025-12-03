<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;
    protected $table = 'settings';
    protected $fillable = [
        'website_name', 'website_logo', 'website_favicon', 'description',
        'email', 'phone1', 'address',
        'facebook', 'twitter', 'instagram', 'youtube',
        'slider1', 'slider2', 'slider3',
    ];
}
