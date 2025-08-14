<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class HomeController extends Controller
{
    public function index()
    {
        $movies = Movie::with('genre')->get(); // Lấy tất cả phim và thể loại
        return view('home', compact('movies')); // Truyền biến $movies vào view
    }
}
