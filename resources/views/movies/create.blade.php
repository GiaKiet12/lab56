@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Thêm phim</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('movies.store') }}" enctype="multipart/form-data">
        @csrf

        <input type="text" name="title" placeholder="Tiêu đề" class="form-control mb-2" value="{{ old('title') }}" required>

        <textarea name="intro" placeholder="Giới thiệu ngắn" class="form-control mb-2" required>{{ old('intro') }}</textarea>

        <textarea name="description" placeholder="Mô tả chi tiết" class="form-control mb-2" required>{{ old('description') }}</textarea>

        <input type="file" name="poster" class="form-control mb-2" required>

        <input type="date" name="release_date" class="form-control mb-2" value="{{ old('release_date') }}" required>

        <select name="genre_id" class="form-control mb-2" required>
            <option value="">-- Chọn thể loại --</option>
            @foreach($genres as $genre)
                <option value="{{ $genre->id }}" {{ old('genre_id') == $genre->id ? 'selected' : '' }}>{{ $genre->name }}</option>
            @endforeach
        </select>

        <button class="btn btn-success">Lưu</button>
    </form>
</div>
@endsection
