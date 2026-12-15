@extends('template.main')

@section('title', "Blog")

@section('content')
    <div class="row py-3 px-3">
        <div class="card">
            <div class="card-body">
                <h1 class="card-title px-1 py-2">{{ $blog->blog_title }}</h1>
                <h6 class="card-text px-3 py-1">{{ $blog->author->name }} | 
                    <span class="badge rounded-pill bg-primary fs-7 px-2 py-1">
                        {{ $blog->category->display_name }}
                    </span> | 
                        @forelse($blogTags[$blog->id] ?? [] as $tag)
                            <span class="badge rounded-pill bg-info fs-7 px-2 py-1">
                                {{ $tag->display_name }}
                            </span>
                        @empty
                            <span class="badge rounded-pill bg-secondary fs-7 px-2 py-1">
                                No Tag
                            </span>
                        @endforelse
                <p class="card-text px-3 py-1">{{ $blog->blog_body }}</p>
            </div>
        </div>
    </div>
    <h1>Comments({{ $blog->comment_count }})</h1>
    <div class="row py-3 px-3">
        @forelse($blog->comment as $comment)
            <div class="row py-1 px-1">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title px-1 py-2">{{ $comment->author->name }} | {{ $comment->created_at->diffForHumans() }}</h6>
                        <p class="card-text px-3 py-1">{{ $comment->content }}</p>
                    </div>
                </div>
            </div>
            @empty
        @endforelse
    </div>
    <form class="row py-3 px-3" method="POST" action="{{ route('blog.comment', ['id' => $blog->id]) }}">
        <div class="input-group">
            <span class="input-group-text">Comment as...</span>
            <select class="form-select" name="user" aria-label="Default select example">
                <option selected>User</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="commentBody" class="form-label"></label>
            <textarea class="form-control" name="comment_body" id="comment_body" rows="3" placeholder="Write Comment here..." maxlength="1000"></textarea>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-dark">Post Comment</button>
        </div>
    </form>
@endsection