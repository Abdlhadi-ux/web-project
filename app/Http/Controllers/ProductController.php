<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category', '');
        $search   = $request->query('search', '');

        $query = Product::with('category');

        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function ($q) use ($like) {
                $q->where('model_name', 'like', $like)
                  ->orWhere('cpu', 'like', $like)
                  ->orWhere('gpu', 'like', $like);
            });
            $pageTitle = "Search: \"{$search}\"";
        } elseif ($category !== '') {
            $query->whereHas('category', fn ($q) => $q->where('name', $category));
            $pageTitle = "{$category} Gaming PCs";
        } else {
            $pageTitle = 'All Gaming Builds';
        }

        $products         = $query->orderByDesc('price')->get();
        $filterCategories = ['All', 'Entry', 'Mid-Range', 'Ultra', 'Workstation'];

        return view('products.index', compact(
            'products', 'pageTitle', 'search', 'category', 'filterCategories'
        ));
    }
}
