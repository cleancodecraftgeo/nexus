<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoryController extends Controller
{
    public function index()
    {
        $categories =  Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with([
                'children' => fn(HasMany $query) => $query
                    ->where('is_active', true),
            ])->get();

        return response()->json([
            'categories' => $categories,
        ]);
    }
}
