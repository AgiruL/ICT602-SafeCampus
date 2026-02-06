<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsApiController extends Controller
{
    public function index()
    {
        $news = News::whereNotNull('published_at')->orderBy('published_at', 'desc')->get();
        return response()->json($news);
    }

    public function show(News $news)
    {
        if (! $news->published_at) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json($news);
    }
}