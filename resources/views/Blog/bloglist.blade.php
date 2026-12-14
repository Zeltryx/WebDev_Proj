@extends('template.main')

@section('title', "Blogs")

@section('content')
    <div class="row py-3 px-3">
        <h3>Blog Posts</h3>
    </div>
    <div class="row py-3 px-3">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Description</th>
                    <th scope="col">Author</th>
                    <th scope="col">Created</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $blog)
                    <tr>
                        <td>{{ $blog->blog_title }}</td>
                        <td>{{ $blog->blog_desc }}</td>
                        <td>{{ $blog->author->name }}</td>
                        <td>{{ $blog->published }}</td>
                    </tr>
                @empty

                @endforelse
            </tbody>
        </table>
    </div>
@endsection