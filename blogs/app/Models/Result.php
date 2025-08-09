<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Result extends Model
{
    protected $fillable = [
        "name", 
        "class",
        "regno",
        "rollno" ,
        "sec",
        "term",
        "sci",
        "sco",
        "eng",
        "hep_oep",
        "nep",
        "math",
        "comp",
        "optmath",
        "total",
        "div"
    ];
    use HasFactory,SoftDeletes;
}
 