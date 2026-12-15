@extends('template.main')

@section('title', "Trash Bin")

@section('content')
    <div class="row py-3 px-3">
        <h3>Trash</h3>
    </div>

    @if (session('success'))
        <div class="alert bg-success-subtle text-success border-0 rounded-3 py-2 px-3 mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif
    
    {{--Users--}}
    <div class="row py-3 px-3">
        <h5 class="mb-3">Users</h5>
        <ul class="list-group list-group-flush px-3">
            @forelse ($trashedUsers as $user)
                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                    <div>
                        <span class="fw-medium">{{ $user->name }}</span>
                        <span class="text-secondary"> &middot; deleted {{ $user->deleted_at->diffForHumans() }}</span>
                    </div>
                    <div class="d-flex gap-3">
                        <form method="POST" action="{{ route('trash.users.restore', $user->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-link text-success text-decoration-none p-0 align-baseline">Restore</button>
                        </form>
                        <button
                            type="button"
                            class="btn btn-link text-danger text-decoration-none p-0 align-baseline"
                            data-bs-toggle="modal"
                            data-bs-target="#forceDeleteUserModal-{{ $user->id }}"
                        >
                            Delete forever
                        </button>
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
        <ul class="list-group list-group-flush px-3">
            @forelse ($trashedBlogs as $blog)
                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                    <div>
                        <span class="fw-medium">{{ $blog->blog_title }}</span>
                        <span class="text-secondary"> &middot; by {{ $blog->author?->name ?? 'Unknown Author' }} &middot; deleted {{ $blog->deleted_at->diffForHumans() }}</span>
                    </div>
                    <div class="d-flex gap-3">
                        <form method="POST" action="{{ route('trash.blogs.restore', $blog->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-link text-success text-decoration-none p-0 align-baseline">Restore</button>
                        </form>
                        <button
                            type="button"
                            class="btn btn-link text-danger text-decoration-none p-0 align-baseline"
                            data-bs-toggle="modal"
                            data-bs-target="#forceDeleteBlogModal-{{ $blog->id }}"
                        >
                            Delete forever
                        </button>
                    </div>
                </li>
            @empty
                <li class="list-group-item px-0 py-3 text-secondary">No deleted blogs.</li>
            @endforelse
        </ul>
    </div>

    @foreach ($trashedUsers as $user)
        <x-delete-modal
            id="forceDeleteUserModal-{{ $user->id }}"
            :action="route('trash.users.forceDelete', $user->id)"
            button-text="Delete forever"
        >
            Permanently delete {{ $user->name }}? This action cannot be undone.
        </x-delete-modal>
    @endforeach

    @foreach ($trashedBlogs as $blog)
        <x-delete-modal
            id="forceDeleteBlogModal-{{ $blog->id }}"
            :action="route('trash.blogs.forceDelete', $blog->id)"
            button-text="Delete forever"
        >
            Permanently delete {{ $blog->blog_title }}? This action cannot be undone.
        </x-delete-modal>
    @endforeach
@endsection