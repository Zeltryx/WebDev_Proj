<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    public function author (){
        return $author = $this->BelongsTo(Author::class);
    }
}
