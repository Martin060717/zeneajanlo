<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    // modellezzük a filmeket egy tömbbel
    public static function getAlbums() {
        return [
            1 => [
                'title' => 'Back in Black',
                'artist' => 'AC/DC',
                'genre' => 'rock',
                'year' => 1980,
                'description' => 'A klasszikus hard rock album.',
                'poster' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQy8AIKPU8BPTIBzfF3y0oQcoejjeBLKZZoHw&s'
            ],
            2 => [
                'title' => 'Thriller',
                'artist' => 'Michael Jackson',
                'genre'=> 'pop',
                'year' => 1982,
                'description'=> 'Minden idők legnagyobb példányszámú albuma.',
                'poster'=> 'https://upload.wikimedia.org/wikipedia/en/5/55/Michael_Jackson_-_Thriller.png'
            ],
            3 => [
                'title' => 'Kind of Blue',
                'artist' => 'Miles Davis',
                'genre'=> 'jazz',
                'year' => 1959,
                'description'=> 'A jazz egyik legikonikusabb lemeze.',
                'poster'=> 'https://upload.wikimedia.org/wikipedia/en/thumb/1/19/KindofBlue_JM.jpg/250px-KindofBlue_JM.jpg'
            ],
            4 => [
                'title' => 'Nevermind',
                'artist' => 'Nirvana',
                'genre' => 'rock',
                'year' => 1991,
                'description' => 'Ez a legsikeresebb albumuk gyémántlemez lett az USA-ban',
                'poster' => 'https://upload.wikimedia.org/wikipedia/hu/thumb/3/35/Nirvana_-_Nevermind_%28album_cover%29.jpg/250px-Nirvana_-_Nevermind_%28album_cover%29.jpg'
            ],
            5 => [
                'title' => 'Future Nostalgia',
                'artist' => 'Dua Lipa',
                'genre' => 'pop',
                'year' => 2020,
                'description' => 'A Future Nostalgia Dua Lipa angol énekesnő második stúdióalbuma',
                'poster' => 'https://upload.wikimedia.org/wikipedia/en/thumb/f/f5/Dua_Lipa_-_Future_Nostalgia_%28Official_Album_Cover%29.png/250px-Dua_Lipa_-_Future_Nostalgia_%28Official_Album_Cover%29.png'
            ],
            6 => [
                'title' => 'A Love Supreme',
                'artist' => 'John Coltrane',
                'genre' => 'jazz',
                'year' => 1965,
                'description' => 'Coltrane legjobb munkái között tartják számon.',
                'poster' => 'https://upload.wikimedia.org/wikipedia/en/thumb/9/9a/John_Coltrane_-_A_Love_Supreme.jpg/250px-John_Coltrane_-_A_Love_Supreme.jpg'
            ],


        ];
    }
}
