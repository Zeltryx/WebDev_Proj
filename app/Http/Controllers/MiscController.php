<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MiscController extends Controller
{
    public function default(){
        return redirect()->route('user.savedList');
    }

    public function fallbackHandle(){
        return view('misc.fallback');
    }
}