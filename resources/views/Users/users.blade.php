@extends('Template.main')

@section('title', 'Users')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Users</h2>
        <a href="{{ route('users.create') }}" class="btn btn-dark px-3 py-2 rounded-3">Add user</a>
    </div>

    @if (session('success'))
        <div class="alert bg-success-subtle text-success border-0 rounded-3 py-2 px-3 mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-center mb-4">
        <div class="col-md-7">
            <input
                type="text"
                name="q"
                value="{{ $q ?? request('q') }}"
                class="form-control"
                placeholder="Search name or email"
            >
        </div>

        <div class="col-md-3">
            <select name="status_id" class="form-select">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option
                        value="{{ $status->id }}"
                        @selected((string) ($statusId ?? request('status_id')) === (string) $status->id)
                    >
                        {{ $status->display_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2 d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-dark px-3 rounded-3">Filter</button>
            <a href="{{ route('users.index') }}" class="text-secondary text-decoration-none">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-2">
            <thead>
                <tr class="text-muted border-bottom">
                    <th class="py-2">Name</th>
                    <th class="py-2">Email</th>
                    <th class="py-2">Status</th>
                    <th class="py-2">Blogs</th>
                    <th class="py-2 text-end"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="py-3">{{ $user->name }}</td>
                        <td class="py-3">{{ $user->email_address }}</td>
                        <td class="py-3">
                            <x-status-badge :status="$user->status" />
                        </td>
                        <td class="py-3">
                            <span class="badge rounded-pill text-primary bg-primary-subtle px-3 py-1">
                                {{ $user->blogs_count }} {{ \Illuminate\Support\Str::plural('post', $user->blogs_count) }}
                            </span>
                        </td>
                        <td class="py-3 text-end">
                            <a href="{{ route('users.edit', $user->id) }}" class="text-primary text-decoration-none me-3">Edit</a>
                            <button
                                type="button"
                                class="btn btn-link text-danger text-decoration-none p-0 align-baseline"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteUserModal-{{ $user->id }}"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No users found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @php
        $selectedStatus = $statuses->firstWhere('id', (int) ($statusId ?? request('status_id')));
    @endphp
    <div class="text-muted mt-2">
        {{ $users->count() }} {{ \Illuminate\Support\Str::plural('user', $users->count()) }}@if ($selectedStatus), status: {{ $selectedStatus->display_name }}@endif
    </div>

    @foreach ($users as $user)
        <div class="modal fade" id="deleteUserModal-{{ $user->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Move <strong>{{ $user->name }}</strong> to trash?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form method="POST" action="{{ route('users.destroy', $user->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Move to trash</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection