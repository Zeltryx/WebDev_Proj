@extends('template.main')

@section('title', "Edit Blog")

@section('content')
    <div class="row py-3 px-3">
        <h3>Edit Blog</h3>
    </div>
    <div class="row py-3 px-3">
        <form method="POST" action="{{ route('blog.save', $blog->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group row">
                <div class="mb-3">
                    <label for="blog_author">Author</label>
                    <select class="form-select" id="blog_author" name="blog_author" aria-label="Author select">
                        <option value="">Author</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ old('blog_author', $blog->author_id) == $author->id ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>   
                </div>
                <div class="mb-3">
                    <label for="blog_category">Category</label>
                    <select class="form-select" id="blog_category" name="blog_category" aria-label="Category select">
                        <option value="">No Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('blog_category', $blog->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->display_name }}
                            </option>
                        @endforeach
                    </select>   
                </div>
                <div class="mb-3">
                    <label for="blog_title" class="form-label">Title</label>
                    <input type="text" class="form-control" name="blog_title" id="blog_title" placeholder="Blog Title" value="{{ old('blog_title', $blog->blog_title) }}" maxlength="255">
                </div>
                <div class="mb-3">
                    <label for="blog_desc" class="form-label">Description</label>
                    <input type="text" class="form-control" name="blog_desc" id="blog_desc" placeholder="Blog Description" value="{{ old('blog_desc', $blog->blog_desc) }}" maxlength="255">
                </div>
                <div class="mb-3">
                    <label class="form-label">Tags</label>
                    <div>
                        @foreach($tags as $tag)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="blog_tag[]" id="blog_tag_{{ $tag->id }}" value="{{ $tag->id }}" 
                                    {{ in_array($tag->id, old('blog_tag', $selectedTags)) ? 'checked' : '' }}>
                                <label class="form-check-label" for="blog_tag_{{ $tag->id }}">{{ $tag->display_name ?? $tag->name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mb-3">
                    <label for="blog_body" class="form-label">Body</label>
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
                            <textarea id="blog_body" name="blog_body" class="form-control" rows="6" placeholder="Write here..." maxlength="1000">{{ old('blog_body', $blog->blog_body) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-dark">Save Changes</button>
                </div> 
            </div>
        </form>
    </div>
@endsection