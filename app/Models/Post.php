<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory; // <-- Ye line add karo

    protected $fillable = [
        'user_id',
        'title',
        'body',
        'image',
    ];
}
