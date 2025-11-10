@extends('layout')

@section('content')
    <div class="container">
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" href="{{ route('albums.show', $previousId) }}">Előző</a></li>
                <li class="page-item"><a class="page-link" href="{{ route('albums.show', $nextId) }}">Következő</a></li>
            </ul>
        </nav>

        <h1>Album Details</h1>
        <p>Title: {{ $album['title'] }}</p>
        <p>Year: {{ $album['year'] }}</p>
        <p>Előadó: {{ $album['artist'] }}</p>
        <p>Műfaj: <span class="badge text-bg-warning">{{ $album['genre'] }}</span></p>
        <p>Hosszab leírás: {{ $album['description'] }}</p>

        <div class="text-center">
            <img src="{{ $album['poster'] }}" class="rounded" alt="{{ $album['title'] }}">
        </div>
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item"><a class="page-link" href="{{ route('albums.show', $previousId) }}">Előző</a></li>
                <li class="page-item"><a class="page-link" href="{{ route('albums.show', $nextId) }}">Következő</a></li>
            </ul>
        </nav>
        <h2>Hasonló albumok:</h2>
        <ul>
            @foreach ($sameGenreAlbums as $id => $album)
                <li><a href="{{ route('albums.show', $id) }}">{{ $album['title'] }} ({{ $album['year'] }})</a></li>
            @endforeach
        </ul>


    </div>
@endsection
