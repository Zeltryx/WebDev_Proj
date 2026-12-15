<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $primaryKey = 'id';

    public function author (){
        return $author = $this->belongsTo(author::class);
    }

    public function blog (){
        return $blog = $this->belongsTo(blog::class);
    }
}
