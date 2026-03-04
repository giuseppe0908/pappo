<?php

namespace App\Http\Controllers;

use App\Category;
use App\Http\Resources\CategoryResource;

class CategoryController extends Controller
{
    
    public function index()
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return response()->json([
          'data' => CategoryResource::collection($categories),
          'success' => true
        ]);
    }
}
