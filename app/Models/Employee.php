<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int,string>
     */
    protected $fillable = [
        'name',
        'email',
        'position',
        'photo_path',
        'qr_code',
    ];

    /**
     * Casts
     *
     * @var array<string,string>
     */
    protected $casts = [
        // add casts later if needed
    ];
}
