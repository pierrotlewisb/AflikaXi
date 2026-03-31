<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MainController extends Controller
{
    //
    public function Home(Request $request)
    {
        // dd($request->user()->hasRole('acheteur'));
        return Inertia::render('Home');
    }

    public function tarifs()
    {
        return Inertia::render('Tarifs');
    }

    public function services()
    {
        return Inertia::render('Services');
    }

    public function propos()
    {
        return Inertia::render('Propos');
    }

    public function articles(Request $request){
        $query = Product::with(['coverImage', 'store', 'category'])
            ->where('status', 'active');

        // Search
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        // Category filter
        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $childIds = $category->children()->pluck('id')->toArray();
                $ids      = array_merge([$category->id], $childIds);
                $query->whereIn('category_id', $ids);
            }
        }

        // Price filters
        if ($request->filled('min_price')) {
            $query->where('base_price', '>=', (float) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('base_price', '<=', (float) $request->max_price);
        }

        // Handmade filter
        if ($request->boolean('handmade')) {
            $query->where('is_handmade', true);
        }

        // Sort
        match ($request->sort) {
            'price_asc'  => $query->orderBy('base_price', 'asc'),
            'price_desc' => $query->orderBy('base_price', 'desc'),
            'rating'     => $query->orderBy('rating_avg', 'desc'),
            'popular'    => $query->orderBy('view_count', 'desc'),
            default      => $query->latest(),
        };

        $products = $query->paginate(24)->appends($request->only(['q', 'category', 'min_price', 'max_price', 'handmade', 'sort']));


        // dd($products);

        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('display_order')
            ->get();

        $categoriesList = Category::all();

        return Inertia::render('Articles', [
            'categoriesList' => $categoriesList,
            'products'   => $products,
            'categories' => $categories,
            'filters'    => $request->only(['q', 'category', 'min_price', 'max_price', 'handmade', 'sort']),
        ]);
    }
}
