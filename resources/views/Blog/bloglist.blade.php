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
                <input class="form-control me-2" type="search" placeholder="Search Title" aria-label="Search"/>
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
            <select class="form-select" name="blog_author" aria-label="Default select example">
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
                            <span class="badge rounded-pill bg-info fs-6 px-2 py-1">
                                {{ $blog->category->display_name }}
                            </span>
                            <h4 class="card-title px-1 py-2">
                                <a href="{{ route('blog.view', ['id' => $blog->id]) }}" class="text-decoration-none text-reset">
                                    {{ $blog->blog_title }}
                                </a>
                            </h4>
                            <p class="card-text px-3 py-1">{{ $blog->blog_desc }}</p>
                        </div>
                        <div class="card-footer">
                            {{ $blog->author->name }} | {{ $blog->published }}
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
    <div class="row sticky-bottom py-3 px-3">
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item">
                    <a class="page-link" href="#" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
                <li class="page-item"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
@endsection