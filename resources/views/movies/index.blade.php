@extends('layouts.app')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<div class="container">
    <h1 class="mb-4"> Danh sách phim</h1>
    <a href="{{ route('movies.create') }}" class="btn btn-primary mb-3"> Thêm phim</a>

    @foreach($movies as $movie)
        <div class="card mb-3">
            <div class="card-body d-flex">
                {{-- Hiển thị poster nếu có --}}
                {{-- <h5 class="card-title">{{ $movie->title }}</h5> --}}
                @if ($movie->poster)
                    <div class="me-3">
                        @if (Str::startsWith($movie->poster, ['http://', 'https://']))
                            <img src="{{ $movie->poster }}" width="120" style="object-fit: cover;">
                        @else
                            <img src="{{ asset('storage/' . $movie->poster) }}" width="120" style="object-fit: cover;">
                        @endif
                    </div>
                @endif

                {{-- Thông tin phim --}}
                <div>
                    <h4>{{ $movie->title }}</h4>
                    <p><strong>Thể loại:</strong> {{ $movie->genre->name }}</p>
                    <p><strong>Ngày công chiếu:</strong> {{ $movie->release_date }}</p>

                    <a href="{{ route('movies.edit', $movie) }}" class="btn btn-sm btn-warning">✏️ Sửa</a>
                    <form method="POST" action="{{ route('movies.destroy', $movie) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">🗑️ Xóa</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
