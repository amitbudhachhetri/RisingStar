<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassElectionRecord extends Model
{
    use HasFactory;

    protected $fillable = ['admin_detail', 'candidates_data'];
    //Tell laravel to fetch text values and set them as arrays
    protected $casts = [
    'admin_detail' => 'array',
    'candidates_data' => 'array'
    ];

    // protected $attributes = [
    //     'candidates_data' => '[]'
    //  ];
}
