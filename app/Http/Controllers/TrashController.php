<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TrashController extends Controller
{
    public function trashBin()
    {
        $trashedUsers = Author::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->get();

        return view('Trash.bin', compact('trashedUsers'));
    }

    public function restoreUser($id)
    {
        $user = Author::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('trash.view')->with('success', 'User restored');
    }

    public function forceDeleteUser($id)
    {
        $user = Author::onlyTrashed()->findOrFail($id);
        $user->forceDelete();

        return redirect()->route('trash.view')->with('success', 'User permanently deleted');
    }
}