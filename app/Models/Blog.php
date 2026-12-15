<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $primaryKey = 'id';

    public function author (){
        return $author = $this->BelongsTo(Author::class);
    }

    public function category (){
        return $category = $this->BelongsTo(Category::class);
    }

    public function tag (){
        return $tag = $this->belongsToMany(tag::class);
    }

    public function comment (){
        return $comment = $this->hasMany(Comment::class);
    }
}
