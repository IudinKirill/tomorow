<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return Category::all();
    }

    public function show(Category $category)
    {
        return $category;
    }

    public function delete(Category $category)
    {
        $category->delete();
        return response()->json([
            'error' => false,
            'message' => 'Category delete'
        ]);
    }
}
