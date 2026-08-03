<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Enums\ContentStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Display a listing of published gallery photos.
     */
    public function index(Request $request): View
    {
        $selectedCategory = $request->input('category');

        $query = Gallery::where('status', ContentStatus::PUBLISHED)
            ->orderBy('published_at', 'desc');

        if (!empty($selectedCategory)) {
            $query->where('category', $selectedCategory);
        }

        $galleries = $query->paginate(12)->withQueryString();

        // Get unique categories for filtering
        $categories = Gallery::where('status', ContentStatus::PUBLISHED)
            ->whereNotNull('category')
            ->groupBy('category')
            ->pluck('category')
            ->toArray();

        return view('gallery', compact('galleries', 'categories', 'selectedCategory'));
    }
}
