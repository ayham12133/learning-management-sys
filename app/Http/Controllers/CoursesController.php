<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Category;

class CoursesController extends Controller
{
    public function index(Request $request){
        $query = Course::with(['instructor', 'category'])
            ->where('status', '1'); // Only active courses

        // Category filter
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('instructor', function($instructorQuery) use ($search) {
                      $instructorQuery->where('firstName', 'like', "%{$search}%")
                                     ->orWhere('lastName', 'like', "%{$search}%");
                  });
            });
        }

        // Rating filter
        if ($request->has('rating') && $request->rating) {
            $query->where('rating', '>=', $request->rating);
        }

        // Price filter
        if ($request->has('price_min') && $request->price_min) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->has('price_max') && $request->price_max) {
            $query->where('price', '<=', $request->price_max);
        }

        // Sorting
        $sortBy = $request->get('sort', 'relevance');
        switch ($sortBy) {
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('rating', 'desc'); // Default to relevance (rating)
        }

        $courses = $query->paginate(9); // 9 courses per page for 3x3 grid
        $categories = Category::active()->ordered()->get();
        
        return view('courses', compact('courses', 'categories'));
    }
}
