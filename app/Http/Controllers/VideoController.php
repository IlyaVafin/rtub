<?php

namespace App\Http\Controllers;

use App\Http\Resources\VideoResource;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->query('query');
        $videos = Video::query()
            ->where('status', 'approved')->orWhere(fn($q) => $q->where('name', 'like', '%' . $search . '%'));
        if($request->filled('min_views')) {
            $videos->where('views', ">=", $request->min_views);
        }
        if($request->filled('max_views')) {
            $videos->where('view', '<=', $request->max_views);
        }
        $videos = $videos->orderBy('views', $request->sort == 'asc' ? 'asc' : 'desc')->paginate(10);
        return response()->json([
            "data" => [
                "videos" => VideoResource::collection($videos),
                "per_page" => $videos->perPage(),
                "current_page" => $videos->currentPage(),
                "last_page" => $videos->lastPage(),
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            "name" => "required|string|min:3|max:255",
            "description" => "sometimes|string|min:10",
            "preview" => "sometimes|image|mimes:png,jpg|max:2560",
            "video" => "required|file|mimetypes:video/mp4|max:4096",
        ]);
        $video = Video::create([$data]);
        $video->withDescription = true;
        return response()->json([
            "data" => new VideoResource($video)
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Video $video)
    {
        if($video->status != 'approved') {
            abort(403);
        }
        $video->withDescription = true;
        return response()->json([
            "data" => [
                "video" => new VideoResource($video),
            ]
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Video $video)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Video $video)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Video $video)
    {
        //
    }
}
