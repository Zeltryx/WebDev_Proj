@extends('template.main')

@section('title', "User Page")

@section('content')
    <div class="row py-3 px-3">
        <h3>Author Account Submission</h3>
    </div>
    <div class="row py-3 px-3">
        <form method="POST" action="{{ route('user.save') }}">
            @csrf
            <div class="row">
                <div class="mb-3 col-lg-5 col-sm-12">
                    <label for="exampleFullname" class="form-label">Author Name</label>
                    <input type="text" class="form-control" name="username" id="author" placeholder="Firstname Lastname">
                </div>
                <div class="mb-3 col-lg-5 col-sm-12">
                    <label for="exampleEmailAddress" class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="email_address" id="emailAddress" placeholder="name@example.com">
                </div>
                <div class="mb-3 text-center col-lg-2 col-sm-12 py-4">
                    <button type="submit" class="btn btn-dark">Save User</button>
                </div> 
            </div>
        </form>
    </div>
    <div class="row py-3 px-3">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email Address</th>
                    <th scope="col">Blogs</th>
                </tr>
            </thead>
            <tbody>
                @forelse($authors as $author)
                <tr>
                    <td>{{ $author->name }}</td>
                    <td>{{ $author->email_address }}</td>
                    <td>{{ $author->blog_count }} Post/s</td>
                </tr>
            @empty

            @endforelse
            </tbody>
        </table>
    </div>
@endsection