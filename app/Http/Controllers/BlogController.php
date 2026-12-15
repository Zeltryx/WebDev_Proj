<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    public function blogList (Request $request){
        Log::info('===================== | blogList');

        $author = trim($request->input('blog_author', ''));
        $category = trim($request->input('blog_category', ''));

        $blogs = Blog::with(['author', 'category'])
            ->when($request->filled('q'), function ($query) use ($request){
                $query->where('blog_title', 'like', '%' . $request->q . '%');
            })
            ->when($author !== '' && $author !== 'All Author', function ($query) use ($author) {
                $query->where('author_id', $author);
            })
            ->when($category !== '' && $category !== 'All Categories', function ($query) use ($category) {
                $query->where('category_id', $category);
            })
            ->latest('id')->paginate(9)->withQueryString();
        
        $categories = Category::all();
        $authors = Author::all();

        $blogTags = DB::table('blog_tags')
            ->join('tags', 'blog_tags.tag_id', '=', 'tags.id')
            ->whereIn('blog_tags.blog_id', $blogs->pluck('id'))
            ->select('blog_tags.blog_id', 'tags.id', 'tags.name', 'tags.display_name')
            ->get()
            ->groupBy('blog_id');

        return view('blog.bloglist', compact('blogs', 'categories', 'authors', 'blogTags'));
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
        $tags = $request->input('blog_tag', []);
        $blog_body = $request->input('blog_body');
        $published = date('Y-m-d');

        $blog_id = DB::table('blogs')->insertGetId([
            "blog_title" => $blog_title,
            "blog_desc" => $blog_desc,
            "author_id" => $blog_author,
            "blog_body" => $blog_body,
            "created_at" => $published,
            "category_id" => $blog_category
        ]);

        if (!empty($tags)) {
            $pivotData = [];
            foreach ($tags as $tag_id) {
                $pivotData[] = [
                    'blog_id' => $blog_id,
                    'tag_id'  => $tag_id,
                ];
            }
            DB::table('blog_tags')->insert($pivotData);
        }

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

    public function editBlogView($id){
        Log::info('===================== | editBlogView');
        $blog = Blog::with(['author', 'category'])->findOrFail($id);
        $authors = Author::all();
        $categories = Category::all();
        $tags = Tag::all();

        $selectedTags = DB::table('blog_tags')->where('blog_id', $id)->pluck('tag_id')->toArray();

        return view('blog.editblog', compact('blog', 'authors', 'categories', 'tags', 'selectedTags'));
    }

    public function editBlog(Request $request, $id){
        Log::info('===================== | editBlog');

        $oldBlog = Blog::findOrFail($id);

        $blog_author = $request->input('blog_author');
        $blog_category = $request->input('blog_category');
        $blog_title = $request->input('blog_title');
        $blog_desc = $request->input('blog_desc');
        $tags = $request->input('blog_tag', []);
        $blog_body = $request->input('blog_body');

        DB::table('blogs')->where('id', $id)->update([
            "blog_title" => $blog_title,
            "blog_desc" => $blog_desc,
            "author_id" => $blog_author,
            "blog_body" => $blog_body,
            "category_id" => $blog_category
        ]);

        DB::table('blog_tags')->where('blog_id', $id)->delete();
        if (!empty($tags)) {
            $pivotData = [];
            foreach ($tags as $tag_id) {
                $pivotData[] = [
                    'blog_id' => $id,
                    'tag_id'  => $tag_id,
                ];
            }
            DB::table('blog_tags')->insert($pivotData);
        }

        if ($oldBlog->author_id != $blog_author) {
            DB::table('authors')->where('id', $oldBlog->author_id)->decrement('blog_count');
            DB::table('authors')->where('id', $blog_author)->increment('blog_count');
        }

        return redirect()->route('blog.list');
    }

    public function softDeleteBlog($id){
        Log::info('====================== | deleteBlog');
        $blog = Blog::findOrFail($id);

        DB::table('authors')->where('id', $blog->author_id)->decrement('blog_count');

        $blog->delete();

        return redirect()->route('blog.list');
    }

    public function deleteComment($id){
        Log::info('====================== | deleteComment');
        $comment = DB::table('comments')->where('id', $id)->first();

        if ($comment) {
            $blogId = $comment->blog_id;
            DB::table('comments')->where('id', $id)->delete();
            return redirect()->route('blog.view', ['id' => $blogId]);
        }

        return redirect()->route('blog.list');
    }

}

