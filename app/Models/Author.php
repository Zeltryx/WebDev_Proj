<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    public function blog (){
        return $name = $this->HasMany(Blog::class);
    }
}
