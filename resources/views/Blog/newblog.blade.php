@extends('template.main')

@section('title', "Create Blog")

@section('content')
    <div class="row py-3 px-3">
        <h3>Write New Blog</h3>
    </div>
    <div class="row py-3 px-3">
        <form method="POST" action="{{ route('blog.publish') }}">
            @csrf
            <div class="form-group row">
                <div class="mb-3">
                    <label for="exampleStatus">Author</label>
                    <select class="form-select" name="blog_author" aria-label="Default select example">
                        <option selected>Author</option>
                        @foreach($authors as $author)
                            <option value=" {{ $author->id }}">{{ $author->name }}</option>
                        @endforeach
                    </select>   
                </div>
                <div class="mb-3">
                    <label for="exampleBlogTitle" class="form-label">Title</label>
                    <input type="text" class="form-control" name="blog_title" id="blog_title" placeholder="Blog Title">
                </div>
                <div class="mb-3">
                    <label for="exampleBlogDesc" class="form-label">Description</label>
                    <input type="text" class="form-control" name="blog_desc" id="blog_desc" placeholder="Blog Description">
                </div>
                <div class="mb-3">
                    <label for="exampleBlogBody" class="form-label">Body</label>
                    <textarea class="form-control" name="blog_body" id="blog_body" rows="3" placeholder="Write here..."></textarea>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-dark">Publish Blog</button>
                </div> 
            </div>
        </form>
    </div>
@endsection