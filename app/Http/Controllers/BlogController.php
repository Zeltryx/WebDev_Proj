<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    public function blogList (){
        Log::info('===================== | blogList');
        $blogs = Blog::with('author')->get();
        return view('blog.bloglist', compact('blogs'));
    }

    public function createBlogView (){
        Log::info('===================== | createBlogView');
        $authors = Author::with('blog')->get();
        return view('blog.newblog', compact('authors'));
    }

    public function createBlog (Request $request){
        Log::info('===================== | createBlog');
        $blog_author = $request->input('blog_author');
        $blog_title = $request->input('blog_title');
        $blog_desc = $request->input('blog_desc');
        $blog_body = $request->input('blog_body');
        $published = date('Y-m-d');

        DB::table('blogs')->insert([
            "blog_title" => $blog_title,
            "blog_desc" => $blog_desc,
            "author_id" => $blog_author,
            "blog_body" => $blog_body,
            "published" => $published
        ]);
        
        DB::table('authors')->where('id', $blog_author)->increment('blog_count');

        return redirect()->route('blog.list');
    }
}

