<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function users (){
        Log::info('===================== | users');
        $authors = DB::table('authors')->get();
        return view ('users.users', compact('authors'));
    }

    public function userAdd (Request $request){
        Log::info('===================== | userAdd');
        //dd($request);
        $name = $request->input('username');
        $email_address = $request->input('email_address');

        DB::table('authors')->insert([
            "name" => $name,
            "email_address" => $email_address
        ]);

        return redirect()->route('user.savedList');
    }
}
