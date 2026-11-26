<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{

    public function index(Request $request) {
        $search = $request->query('query');
        $videos = Video::query()
            ->where('status', 'moderation')
            ->where(fn($q) => $q->where('name', 'like', "%{$search}%"))->paginate(10);
        return view('videos', compact('videos'));
    }

    public function login(Request $request) {
       return view('login');
    }
    public function auth(Request $request) {
        $data = $request->validate([
            "email" => "required|email",
            "password" => "required|min:3"
        ]);
        if(Auth::attempt($data)) {
            if(auth()->user()->superuser == false) {
                return back()->withErrors(['error' => "You are not admin"]);
            }
            $request->session()->regenerate();
            return redirect('/rtub_admin/videos');
        } else {
            return back()->withErrors(['error' => "Invalid email or password"]);
        }
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/rtub_admin');
    }

    public function approve(Request $request, Video $video) {
        $video->update(['status' => 'approved']);
        return back();
    }
    public function reject(Request $request, Video $video) {
        $video->update(['status' => 'rejected']);
        return back();
    }
}
