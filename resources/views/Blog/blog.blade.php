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
                </h6>
                <p class="card-text px-3 py-1">{{ $blog->blog_body }}</p>
            </div>
        </div>
    </div>
    <h1>Comments({{ $blog->comment_count }})</h1>
    <div class="row py-3 px-3">
        @forelse($blog->comment as $comment)
            <div class="row py-1 px-1">
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-title px-1 py-2">{{ $comment->author->name }} | {{ $comment->created_at->diffForHumans() }}</h6>
                            <p class="card-text px-3 py-1 mb-0">{{ $comment->content }}</p>
                        </div>
                        <div>
                            <strong>
                                <a href="#" 
                                class="text-decoration-none link-danger" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteCommentModal" 
                                data-url="{{ route('comment.delete', ['id' => $comment->id]) }}" 
                                data-author="{{ $comment->author->name }}">
                                    Delete
                                </a>
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">No comments yet.</p>
        @endforelse
    </div>
    <form class="row py-3 px-3" method="POST" action="{{ route('blog.comment', ['id' => $blog->id]) }}">
        @csrf
        <div class="input-group">
            <span class="input-group-text">Comment as...</span>
            <select class="form-select" name="user" aria-label="User select">
                <option value="" selected>User</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="comment_body" class="form-label"></label>
            <textarea class="form-control" name="comment_body" id="comment_body" rows="3" placeholder="Write Comment here..." maxlength="1000"></textarea>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-dark">Post Comment</button>
        </div>
    </form>
    <div class="modal fade" id="deleteCommentModal" tabindex="-1" aria-labelledby="deleteCommentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteCommentModalLabel">Delete Comment?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this comment by <strong id="modalCommentAuthor"></strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteCommentForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Comment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        const deleteCommentModal = document.getElementById('deleteCommentModal');
        deleteCommentModal.addEventListener('show.bs.modal', function (event) {
            const link = event.relatedTarget;
            document.getElementById('deleteCommentForm').action = link.getAttribute('data-url');
            document.getElementById('modalCommentAuthor').textContent = link.getAttribute('data-author');
        });
    </script>
@endsection