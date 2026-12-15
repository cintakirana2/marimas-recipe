<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->query('q');

        $recipes = Recipe::with('author')
            ->where('is_published', true)
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                      ->orWhereHas('ingredients', function ($ing) use ($keyword) {
                          $ing->where('ingredient_name', 'like', "%{$keyword}%");
                      });
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('recipes.index', compact('recipes', 'keyword'));
    }

    public function show(Recipe $recipe)
    {
        abort_unless($recipe->is_published, 404);

        $recipe->load(['author', 'ingredients', 'steps']);

        return view('recipes.show', compact('recipe'));
    }
}