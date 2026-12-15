@extends('template.main')

@section('title', "Create Blog")

@section('content')
    <div class="row py-3 px-3">
        <h3>Create Blog</h3>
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
                    <label for="exampleStatus">Category</label>
                    <select class="form-select" name="blog_category" aria-label="Default select example">
                        <option selected>Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->display_name }}</option>
                        @endforeach
                    </select>   
                </div>
                <div class="mb-3">
                    <label for="exampleBlogTitle" class="form-label">Title</label>
                    <input type="text" class="form-control" name="blog_title" id="blog_title" placeholder="Blog Title" maxlength="255">
                </div>
                <div class="mb-3">
                    <label for="exampleBlogDesc" class="form-label">Description</label>
                    <input type="text" class="form-control" name="blog_desc" id="blog_desc" placeholder="Blog Description" maxlength="255">
                </div>
                <div class="mb-3">
                    <label for="exampleBlogTags" class="form-label">Tags</label>
                    <div>
                        @foreach($tags as $tag)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="blog_tag[]" id="blog_tag_{{ $tag->id }}" value="{{ $tag->id }}">
                                <label class="form-check-label" for="blog_tag_{{ $tag->id }}">{{ $tag->display_name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mb-3">
                    <label for="exampleBlogBody" class="form-label">Body</label>
                    <div class="card">
                        <div class="card-header bg-light py-2">
                            <div class="btn-toolbar" role="toolbar" aria-label="Editor toolbar">
                            <div class="btn-group btn-group-sm me-2" role="group">
                                <button type="button" class="btn btn-outline-secondary" title="Bold"><b>B</b></button>
                                <button type="button" class="btn btn-outline-secondary" title="Italic"><i>I</i></button>
                                <button type="button" class="btn btn-outline-secondary" title="Underline"><u>U</u></button>
                            </div>
                            <div class="btn-group btn-group-sm me-2" role="group">
                                <button type="button" class="btn btn-outline-secondary" title="Link">Link</button>
                                <button type="button" class="btn btn-outline-secondary" title="Code">&lt;/&gt;</button>
                            </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <textarea class="form-control" name="blog_body" id="blog_body" rows="3" placeholder="Write here..." maxlength="1000"></textarea>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-dark">Publish Blog</button>
                </div> 
            </div>
        </form>
    </div>
@endsection