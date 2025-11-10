@extends('layout')

@section('content')

<h1>(Kategória: {{ $slug }})</h1>


<ul class="list-group">
    @foreach ($filteredAlbums as $id => $album)
        <li><a class="list-group-item" href="{{ route('albums.show', $id) }}">{{ $album["title"] }} ({{ $album["year"] }}) </li>
    @endforeach
</ul>
@endsection
