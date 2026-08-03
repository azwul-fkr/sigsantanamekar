<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Enums\ContentStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * Display a listing of published news.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        
        $query = News::with('createdBy')
            ->where('status', ContentStatus::PUBLISHED)
            ->orderBy('published_at', 'desc');

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $news = $query->paginate(6)->withQueryString();
        
        // Latest news for sidebar
        $latestNews = News::where('status', ContentStatus::PUBLISHED)
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        return view('news', compact('news', 'latestNews', 'search'));
    }

    /**
     * Display a specific news details.
     */
    public function show(string $slug): View
    {
        $newsItem = News::with('createdBy')
            ->where('slug', $slug)
            ->where('status', ContentStatus::PUBLISHED)
            ->firstOrFail();

        // Increment viewed count if we want or just keep it simple
        
        // Latest news for sidebar
        $latestNews = News::where('status', ContentStatus::PUBLISHED)
            ->where('id', '!=', $newsItem->id)
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        // Related news based on matching terms in excerpt
        $relatedNews = News::where('status', ContentStatus::PUBLISHED)
            ->where('id', '!=', $newsItem->id)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        return view('news-detail', compact('newsItem', 'latestNews', 'relatedNews'));
    }
}
