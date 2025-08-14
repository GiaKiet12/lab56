<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Genre;

class MovieController extends Controller
{
    public function home()
    {
        $movies = Movie::with('genre')->latest()->get();
        return view('home', compact('movies'));
    }

    public function index()
    {
        $movies = Movie::with('genre')->latest()->paginate(10);
        return view('movies.index', compact('movies'));
    }

    public function create()
    {
        $genres = Genre::all();
        return view('movies.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:movies,title',
            'intro' => 'required',
            'description' => 'required',
            'release_date' => 'required|date',
            'genre_id' => 'required|exists:genres,id',
            'poster' => 'required|image|max:2048'
        ]);

        $data = $request->only(['title', 'intro', 'description', 'release_date', 'genre_id']);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Movie::create($data);
        return redirect()->route('movies.index')->with('success', 'Thêm phim thành công!');
    }

    public function edit(Movie $movie)
    {
        $genres = Genre::all();
        return view('movies.edit', compact('movie', 'genres'));
    }

    public function update(Request $request, Movie $movie)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'intro' => 'required|string',
        'release_date' => 'required|date',
        'genre_id' => 'required|exists:genres,id',
        'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // Xử lý ảnh nếu có
    if ($request->hasFile('poster')) {
        $imagePath = $request->file('poster')->store('posters', 'public');
        $validated['poster'] = $imagePath;
    }

    $movie->update($validated);

    return redirect()->route('movies.index')->with('success', 'Cập nhật phim thành công.');
}

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->back()->with('success', 'Xóa phim thành công!');
    }
}
