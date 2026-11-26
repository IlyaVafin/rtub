<?php

namespace App\Http\Controllers;

use App\Http\Resources\DonateResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\VideoResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserController extends Controller
{

    public function index(Request $request, string $nickname) {
        $channel = User::with('videos')->with('donations')->where('nickname', $nickname)->first();
        return response()->json([
            "data" => [
                "profile" => new UserResource($channel),
                "videos" => VideoResource::collection($channel->videos),
            ]
        ]);
    }
    public function register(Request $request) {
        $data = $request->validate([
            "nickname" => "sometimes|string|unique:users|min:3",
            "email" => "required|email|unique:users",
            "avatar" => "sometimes|image|mimes:png|max:2560",
            "password" => "required|string|min:3",
            "birthdate" => "required|date|before_or_equal: -18 years",
        ]);
        if($request->input('nickname') == null) {
            $randomLetters = ['а', 'б', 'в', 'г', 'д', 'е', 'ж'];
            $randomDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
            $result = '';
            for($i = 0; $i < 3; $i++) {
                $result .= $randomLetters[array_rand($randomLetters)];
            }
            $result .= array_rand($randomDigits);
            $data['nickname'] = $result;
        }
        $imagePath = null;
        if($request->hasFile('avatar')) {
            $imagePath = $request->file('avatar')->store('avatars', 'public');
        }
        $user = User::create([
            "nickname" => $data['nickname'],
            "email" => $data['email'],
            "avatar" => Storage::disk('public')->url($imagePath),
            "birthdate" => new \DateTimeImmutable($data['birthdate'])->format('Y-m-d'),
            "password" => $data['password'],
        ]);
        $token = Str::uuid();
        $user->update(["token" => $token]);
        return response()->json([
            "data" => [
                "user" => new UserResource($user),
                "credentials" => [
                    "token" => $token
                ]
            ]
        ], 201);
    }

    public function login(Request $request) {
        $data = $request->validate([
            "email" => "required|email",
            "password" => "required|min:3|string"
        ]);
        if(Auth::attempt($data)) {
            $token = Str::uuid();
            $user = auth()->user();
            $user->update(["token" => $token]);
            return response()->json([
                    "credentials" => [
                        "token" => $token
                    ]
            ]);
        } else {
            return response()->json([
                "message" => "unauthorized",
                "code" => 401
            ], 401);
        }
    }
    public function logout(Request $request) {
        $user = auth()->user();
        $user->update(["token" => null]);
        Auth::logout();
        return response()->noContent();
    }

    public function me(Request $request) {
        $user = auth()->user();
        $videosCount = $user->videos()->count();
        $videosViews = $user->videos()->sum('views');
        return response()->json([
            "data" => [
                "profile" => [
                    "nickname" => $user->nickname,
                    "avatar" => $user->avatar,
                    'count_videos' => $videosCount,
                    'count_views' => $videosViews,
                    'balance' => $user->donations()->sum('sum'),
                ],
                "videos" => VideoResource::collection($user->videos()->get())->additional([
                    "withStatus" => true
                ]),
                "donations" => DonateResource::collection($user->donations()->get())
            ]
        ]);
    }
}
