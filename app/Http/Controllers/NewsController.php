<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;

class NewsController extends Controller
{
    private $firebaseDatabase;

    public function __construct()
    {
        // Initialize Firebase using your .env settings
        $factory = (new Factory)
            ->withServiceAccount(base_path(env('BASE_CREDENTIALS')))
            ->withDatabaseUri(env('BASE_DATABASE_URL'));

        $this->firebaseDatabase = $factory->createDatabase();
    }

    public function index()
    {
        // 1. Fetch Local News (from SQLyog/MySQL)
        $localNews = News::latest()->paginate(10);

        // 2. Fetch Crowdsourced News (from Firebase)
        $firebaseIncidents = $this->firebaseDatabase->getReference('Incidents')->getValue();

        return view('admin.news.index', compact('localNews', 'firebaseIncidents'));
    }

    // Keep your create, store, edit, update, and destroy functions as they are
    public function create() { return view('admin.news.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'image' => 'nullable|url',
            'published_at' => 'nullable|date',
        ]);

        News::create(array_merge($request->only(['title','body','image','published_at']), ['user_id' => auth()->id()]));
        return redirect()->route('admin.news.index')->with('success', 'News created.');
    }

    public function edit(News $news) { return view('admin.news.edit', compact('news')); }

    public function update(Request $request, News $news)
    {
        $request->validate(['title' => 'required|string|max:255', 'body' => 'required|string']);
        $news->update($request->only(['title','body','image','published_at']));
        return redirect()->route('admin.news.index')->with('success', 'News updated.');
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'News deleted.');
    }
}