<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Seller extends Authenticatable
{
    use HasFactory;

    protected $table = 'sellers'; // table name

    protected $fillable = [
        'name', 'email', 'mobile_no', 'country', 'state', 'skills', 'password'
    ];

    public $timestamps = true;
}