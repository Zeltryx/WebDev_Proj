@extends('template.main')

@section('title', "Blogs")

@section('content')
    <div class="row py-3 px-3">
        <div class="col col-lg-6">
            <h3>Blog Posts</h3>
        </div>
        <div class="col col-lg-6">
            <form method="GET" action="{{ route('blog.write') }}">
                <div class="mb-3 text-end">
                    <button type="submit" class="btn btn-dark">New Blog</button>
                </div>
            </form>
        </div>
    </div>
    <form class="row py-2 px-3">
        @csrf
        <div class="col col-lg-5">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input class="form-control me-2" name="q" type="search" placeholder="Search Title" aria-label="Search"/>
            </div>
        </div>
        <div class="col col-lg-3">
            <select class="form-select" name="blog_author" aria-label="Default select example">
                <option selected>All Author</option>
                @foreach($authors as $author)
                    <option value=" {{ $author->id }}">{{ $author->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col col-lg-3">
            <select class="form-select" name="blog_category" aria-label="Default select example">
                <option selected>All Categories</option>
                @foreach($categories as $category)
                    <option value=" {{ $category->id }}">{{ $category->display_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col col-lg-1">
            <div class="mb-3 text-left">
                <button type="submit" class="btn btn-dark">Filter</button>
            </div>
        </div>
    </form>
    <div class="row px-3">
        <div class="row row-cols-3 g-4">
            @forelse($blogs as $blog)
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge rounded-pill bg-primary fs-7 px-2 py-1">
                                {{ $blog->category->display_name }}
                            </span>
                                @forelse($blogTags[$blog->id] ?? [] as $tag)
                                    <span class="badge rounded-pill bg-info fs-7 px-2 py-1">
                                        {{ $tag->display_name }}
                                    </span>
                                @empty
                                    <span class="badge rounded-pill bg-secondary fs-7 px-2 py-1">
                                        No Tag
                                    </span>
                                @endforelse
                            <h4 class="card-title px-1 py-2">
                                <a href="{{ route('blog.view', ['id' => $blog->id]) }}" class="text-decoration-none text-reset">
                                    {{ $blog->blog_title }}
                                </a>
                            </h4>
                            <p class="card-text px-3 py-1">{{ Str::limit($blog->blog_desc, 90) }}</p>
                        </div>
                        <div>
                            <div class="card-footer d-flex justify-content-between align-items-center">
                                {{ $blog->author->name }} | {{ $blog->created_at?->format('M d') }}
                                <span>
                                    <strong>
                                        <a href="{{ route('blog.edit', ['id' => $blog->id]) }}" class="text-decoration-none link-primary">Edit</a>
                                    </strong>
                                    |
                                    <strong>
                                        <a href="#" 
                                        class="text-decoration-none link-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteBlogModal" 
                                        data-url="{{ route('blog.softDelete', ['id' => $blog->id]) }}" 
                                        data-title="{{ $blog->blog_title }}">
                                            Delete
                                        </a>
                                    </strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge rounded-pill bg-info fs-6 px-2 py-1">
                                Category
                            </span>
                            <h4 class="card-title px-1 py-2">
                                <a href="{{ route('fallback.page') }}" class="text-decoration-none text-reset">
                                    Blog Title
                                </a>
                            </h4>
                            <p class="card-text px-3 py-1">Blog Description</p>
                        </div>
                        <div class="card-footer">
                            Author | Publication Date
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
    <div>
        <nav aria-label="Page navigation example">
            <div class="sticky-bottom py-3 px-3">
            @if ($blogs->hasPages())
                <ul class="pagination">
                    <li class="page-item {{ $blogs->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $blogs->previousPageUrl() }}" aria-label="Previous">
                            <i class="bi bi-arrow-left-short"></i>
                        </a>
                    </li>
                    @for ($i = 1; $i <= $blogs->lastPage(); $i++)
                        <li class="page-item {{ $blogs->currentPage() == $i ? 'active' : '' }}">
                            <a class="page-link" href="{{ $blogs->url($i) }}">{{ $i }}</a>
                        </li>
                    @endfor
                    <li class="page-item {{ !$blogs->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $blogs->nextPageUrl() }}" aria-label="Next">
                            <i class="bi bi-arrow-right-short"></i>
                        </a>
                    </li>
                </ul>
            @endif
            </div>
        </nav>
    </div>
    <div class="modal fade" id="deleteBlogModal" tabindex="-1" aria-labelledby="deleteBlogModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteBlogModalLabel">Move to Trash?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to move <strong id="modalBlogTitle"></strong> to the trash?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteBlogForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Move to Trash</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        const deleteModal = document.getElementById('deleteBlogModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const link = event.relatedTarget;
            document.getElementById('deleteBlogForm').action = link.getAttribute('data-url');
            document.getElementById('modalBlogTitle').textContent = link.getAttribute('data-title');
        });
    </script>
@endsection