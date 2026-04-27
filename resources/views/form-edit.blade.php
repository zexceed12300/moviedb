@extends('layouts.app')
@section('title', 'Input Data Movie')
@section('content')
    <h2 class="mb-4">Edit Movie</h2>
    <form action="{{ route('movies.update', ['movie' => $movie->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        @include('partials.movies.form-fields', ['categories' => $categories, 'movie' => $movie])
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
@endsection
