<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class UserController extends Controller
{
    public function edit()
    {
        return view('users.edit'); // View để hiện form đổi avatar
    }

    public function update(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:2048'
        ]);

        $path = $request->file('avatar')->store('avatars', 'public');
        auth()->user()->update(['avatar' => $path]);

        return back()->with('success', 'Cập nhật ảnh thành công!');
    }
}
