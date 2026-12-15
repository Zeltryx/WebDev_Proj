<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $primaryKey = 'id';

    public function blog (){
        return $blog = $this->hasMany(Blog::class);
    }

    public function comment (){
        return $comment = $this->hasMany(Comment::class);
    }
}
