<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory,SoftDeletes;

    public function user()
    {
        return $this->belongsTo('App\Models\User','user_id',"id");
    }

    public function likes()
    {
        return $this->hasMany('App\Models\Like','post_id',"id");
    }

    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

    // public function likes()
    // {
    //     return $this->hasMany(Like::class);
    // }

    public function comments()
    {
        return $this->hasMany('App\Models\Comment','post_id',"id");
    }
}
