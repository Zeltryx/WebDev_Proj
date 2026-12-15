<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Blog;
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

        $trashedBlogs = Blog::onlyTrashed()
            ->with(['author' => fn ($query) => $query->withTrashed()])
            ->orderByDesc('deleted_at')
            ->get();

        return view('Trash.bin', compact('trashedUsers', 'trashedBlogs'));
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

    public function restoreBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);
        $blog->restore();

        if ($blog->author_id) {
            DB::table('authors')->where('id', $blog->author_id)->increment('blog_count');
        }

        return redirect()->route('trash.view')->with('success', 'Blog restored');
    }

    public function forceDeleteBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);

        DB::table('blog_tags')->where('blog_id', $blog->id)->delete();
        DB::table('comments')->where('blog_id', $blog->id)->delete();

        $blog->forceDelete();

        return redirect()->route('trash.view')->with('success', 'Blog permanently deleted');
    }
}