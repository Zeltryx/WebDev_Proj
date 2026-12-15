@extends('template.main')

@section('title', "Bawal Dito")

@section('content')
    <div class="text-center">
        <h1>Nothing To See Here</h1>
        <form method="GET" action="{{ route('default.view') }}">
            <button type="submit" class="btn btn-dark">Go to Default Page</button>
        </form>
    </div>
@endsection