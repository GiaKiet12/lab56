@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Chỉnh sửa phim: {{ $movie->title }}</h1>

    <form method="POST" action="{{ route('movies.update', $movie->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div class="mb-3">
            <label for="title" class="form-label">Tiêu đề</label>
            <input type="text" name="title" value="{{ old('title', $movie->title) }}" class="form-control" required>
        </div>

        {{-- Intro --}}
        <div class="mb-3">
            <label for="intro" class="form-label">Giới thiệu</label>
            <textarea name="intro" class="form-control" rows="4" required>{{ old('intro', $movie->intro) }}</textarea>
        </div>

        {{-- Poster --}}
        <div class="mb-3">
            <label for="poster" class="form-label">Ảnh poster</label>
            @if ($movie->poster)
    <img src="{{ asset('storage/' . $movie->poster) }}" width="120">
@endif
            <input type="file" name="poster" class="form-control">
            <small class="text-muted">Bỏ qua nếu không muốn thay đổi ảnh</small>
        </div>

        {{-- Release date --}}
        <div class="mb-3">
            <label for="release_date" class="form-label">Ngày công chiếu</label>
            <input type="date" name="release_date" value="{{ old('release_date', $movie->release_date) }}" class="form-control" required>
        </div>

        {{-- Genre --}}
        <div class="mb-3">
            <label for="genre_id" class="form-label">Thể loại</label>
            <select name="genre_id" class="form-control" required>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->id }}" {{ $movie->genre_id == $genre->id ? 'selected' : '' }}>
                        {{ $genre->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('movies.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection
