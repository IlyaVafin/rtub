<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function auth(Request $request) {
        $data = $request->validate([
            "email" => "required|email",
            "password" => "required|min:3"
        ]);
        if(Auth::attempt($data)) {
            $request->session()->regenerate();
            return redirect('/rtub_admin');
        }
    }
}
