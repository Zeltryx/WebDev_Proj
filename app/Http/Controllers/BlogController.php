<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Carbon\Traits\Timestamp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    public function blogList (){
        Log::info('===================== | blogList');
        $blogs = Blog::with('author')->get();
        $categories = Category::with('blog')->get();
        $authors = Author::with('blog')->get();
        return view('blog.bloglist', compact('blogs', 'categories', 'authors'));
    }

    public function createBlogView (){
        Log::info('===================== | createBlogView');
        $authors = Author::all();
        $categories = Category::all();
        $tags = Tag::all();
        return view('blog.newblog', compact('authors', 'categories', 'tags'));
    }

    public function createBlog (Request $request){
        Log::info('===================== | createBlog');
        $blog_author = $request->input('blog_author');
        $blog_category = $request->input('blog_category');
        $blog_title = $request->input('blog_title');
        $blog_desc = $request->input('blog_desc');
        $blog_body = $request->input('blog_body');
        $published = date('Y-m-d');

        DB::table('blogs')->insert([
            "blog_title" => $blog_title,
            "blog_desc" => $blog_desc,
            "author_id" => $blog_author,
            "blog_body" => $blog_body,
            "published" => $published,
            "category_id" => $blog_category
        ]);
        
        DB::table('authors')->where('id', $blog_author)->increment('blog_count');

        return redirect()->route('blog.list');
    }

    public function blogView($id){
        Log::info('===================== | blogView');
        $blog = Blog::with(['author', 'comment.author'])->withCount('comment')->findOrFail($id);
        $authors = Author::all();
        return view('blog.blog', compact('blog', 'authors'));
    }

    public function blogComment(Request $request, $id){
        Log::info('===================== | blogComment');

        $user = $request->input('user');
        $comment = $request->input('comment_body');
        $time = date('Y-m-d H:i:s');

        DB::table('comments')->insert([
            'blog_id' => $id,
            'author_id' => $user,
            'content' => $comment,
            'created_at' => $time
        ]);

        return redirect()->route('blog.view', ['id' => $id]);
    }

    public function editBlogView(Request $request){
        Log::info('===================== | editBlogView');
        $authors = Author::all();
        $categories = Category::all();
        $tags = Tag::all();
        return view('blog.editblog', compact('authors', 'categories', 'tags'));
    }

    public function editBlog(Request $request){
        Log::info('===================== | editBlog');
        return redirect()->route('blog.list');
    }
}

