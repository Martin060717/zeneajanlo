@extends('layout')

@section('content')
<h1>Zenei albumajánló</h1>
Üdvözöllek a zenei albumajánló laravel weboldalán!


<h1>Zenei műfajok</h1>
@foreach ($categories as $category)
    <a class="btn btn-warning " href="{{ route('albums.genre', $category) }}">{{ $category }}</a>
@endforeach

<h1>Véletlenszerű album</h1>

<ul class="list-group">
    @for($id = 1; $id <= 1;$id++)
        <li class="list-group-item"><a class="list-group-item" href="{{ route('albums.show', $RandomNumber) }}">{{ $randomAlbum["title"] }} ({{ $randomAlbum["year"] }})</a></li>
    @endfor
</ul>



@endsection
