<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $primaryKey = 'id';    

    public function blog (){
        return $blog = $this->belongsToMany(Blog::class);
    }
}
