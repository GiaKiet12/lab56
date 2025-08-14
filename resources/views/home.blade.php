@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f7f9fc;
    }

    .movie-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        padding: 20px;
    }

    .movie-card {
        background: linear-gradient(135deg, #ffffff, #eaf0ff);
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        padding: 20px;
        text-align: center;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .movie-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .movie-card img {
        max-width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .movie-card h5 {
        margin: 10px 0 5px;
        color: #1a237e;
        font-weight: 600;
    }

    .movie-card p {
        color: #444;
    }

    .movie-card small {
        color: #777;
    }

    h1 {
        color: #2c3e50;
        font-weight: bold;
    }
</style>

<div class="container">
    <h1 style="text-align: center; margin-top: 30px;">Nhiều Lượt Xem Nhất</h1>

    @if($movies->isEmpty())
        <p style="text-align: center; color: #888;">Chưa có phim nào.</p>
    @else
        <div class="movie-grid">
            @foreach($movies as $movie)
                <div class="movie-card">
<img src="{{ asset('storage/' . $movie->poster) }}" alt="{{ $movie->title }}">
                    <h5 class="card-title">{{ $movie->title }}</h5>
                    <p><strong>Thể loại:</strong> {{ $movie->genre->name }}</p>

                    <p>{{ $movie->intro }}</p>
                    <small>Ngày chiếu: {{ $movie->release_date }}</small>
                    {{-- <a href=" https://motchilli.to/phim/quy-cau" class="button">Xem Phim</a> --}}

                </div>
            @endforeach

        </div>
    @endif
</div>
@endsection
