<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
protected $fillable = ['title', 'intro', 'poster', 'release_date', 'genre_id'];

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }
}
