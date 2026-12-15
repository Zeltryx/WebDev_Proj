@extends('Template.main')

@php
    $isEdit = $user->exists;
@endphp

@section('title', $isEdit ? 'Edit user' : 'Add user')

@section('content')
<div class="container py-4">
    <div class="col-md-7 col-lg-6">
        <h2 class="mb-4">{{ $isEdit ? 'Edit user' : 'Add user' }}</h2>

        <form method="POST" action="{{ $isEdit ? route('users.update', $user->id) : route('users.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="name" class="form-label text-muted mb-1">Name</label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name', $user->name) }}"
                    class="form-control py-2 rounded-3 @error('name') is-invalid @enderror"
                >
                @error('name')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email_address" class="form-label text-muted mb-1">Email</label>
                <input
                    type="email"
                    name="email_address"
                    id="email_address"
                    value="{{ old('email_address', $user->email_address) }}"
                    class="form-control py-2 rounded-3 @error('email_address') is-invalid @enderror"
                >
                @error('email_address')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="status_id" class="form-label text-muted mb-1">Status</label>
                <select
                    name="status_id"
                    id="status_id"
                    class="form-select py-2 rounded-3 @error('status_id') is-invalid @enderror"
                >
                    <option value="">No status</option>
                    @foreach ($statuses as $status)
                        <option
                            value="{{ $status->id }}"
                            @selected((string) old('status_id', $user->status_id) === (string) $status->id)
                        >
                            {{ $status->display_name }}
                        </option>
                    @endforeach
                </select>
                @error('status_id')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn btn-dark px-4 py-2 rounded-3">
                    {{ $isEdit ? 'Save changes' : 'Save user' }}
                </button>
                <a href="{{ route('users.index') }}" class="text-secondary text-decoration-none">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection