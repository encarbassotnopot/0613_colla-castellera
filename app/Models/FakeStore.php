<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FakeStore extends Model
{
    protected $fillable = ['title', 'price', 'description', 'category', 'image', 'rate', 'count'];
}
