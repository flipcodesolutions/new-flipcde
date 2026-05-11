<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePlans extends Model
{
    protected $fillable = ['title', 'detail', 'price'];
}
