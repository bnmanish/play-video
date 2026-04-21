<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

function getYouTubeId($url) {
    preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches);
    return $matches[1] ?? null;
}

Route::get('/', function (Request $request) {
    $url = $request->input('url');
    $frames = (int) $request->input('frames', 4);
    $frames = max(1, min($frames, 16));
    
    $videoId = $url ? getYouTubeId($url) : null;
    
    return view('multiple-player', [
        'videoId' => $videoId,
        'frameCount' => $frames,
    ]);
});
