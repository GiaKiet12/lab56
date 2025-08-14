<!-- resources/views/users/edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Cập nhật ảnh đại diện</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="avatar" class="form-label">Chọn ảnh đại diện (tối đa 2MB)</label>
            <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror">
            @error('avatar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>

    @if(auth()->user()->avatar)
        <div class="mt-3">
            <p>Ảnh hiện tại:</p>
            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" width="120" alt="avatar">
        </div>
    @endif
</div>
@endsection
