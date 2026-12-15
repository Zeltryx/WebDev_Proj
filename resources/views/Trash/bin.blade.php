@extends('template.main')

@section('title', "Trash Bin")

@section('content')
    <div class="row py-3 px-3">
        <h3>Trash</h3>
    </div>

    {{--Users--}}
    <div class="row py-3 px-3">
        <h5 class="mb-3">Users</h5>
        <ul class="list-group list-group-flush">
            @forelse ($trashedUsers as $user)
                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                    <div>
                        <span class="fw-medium">{{ $user->name }}</span>
                        <span class="text-secondary"> &middot; deleted {{ $user->deleted_at->diffForHumans() }}</span>
                    </div>
                    <div class="d-flex gap-3">
                        <form method="POST" action="{{ route('trash.users.restore', $user->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-link text-success text-decoration-none p-0">Restore</button>
                        </form>
                        <form method="POST" action="{{ route('trash.users.forceDelete', $user->id) }}" onsubmit="return confirm('Delete this user forever?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link text-danger text-decoration-none p-0">Delete forever</button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="list-group-item px-0 py-3 text-secondary">No deleted users.</li>
            @endforelse
        </ul>
    </div>

    {{--Blogs--}}
    <div class="row py-3 px-3">
        <h5 class="mb-3">Blogs</h5>
        <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                <div>
                    <span class>Unang blog ko</span>
                    <span class="text-secondary"> &middot; by Juan Dela Cruz &middot; deleted 1 hour ago</span>
                </div>
                <div class="d-flex gap-3">
                    <a href="#" class="text-success text-decoration-none">Restore</a>
                    <a href="#" class="text-danger text-decoration-none">Delete forever</a>
                </div>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                <div>
                    <span class>Draft ng tutorial</span>
                    <span class="text-secondary">&middot;</span>
                    <span class="text-secondary">by Maria Santos</span>
                    <span class="text-secondary">&middot;</span>
                    <span class="text-secondary">deleted 2 days ago</span>
                </div>
                <div class="d-flex gap-3">
                    <a href="#" class="text-success text-decoration-none">Restore</a>
                    <a href="#" class="text-danger text-decoration-none">Delete forever</a>
                </div>
            </li>
        </ul>
    </div>
@endsection

{{--<div class="row py-3 px-3">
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
@endsection--}}