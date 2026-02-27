<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // use Authenticatable for Auth

class Admin extends Authenticatable
{
    use HasFactory;

    protected $table = 'admins'; // table name
    protected $fillable = ['name', 'email', 'password'];

    // Disable timestamps if not used
    public $timestamps = true; // or false if you don't have created_at/updated_at
}