<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->query('search') ?? $request->query('q');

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
            ->take(12)
            ->get();

        return view('recipes.index', compact('recipes', 'keyword'));
    }

    public function show(Recipe $recipe)
    {
        abort_unless($recipe->is_published, 404);

        $recipe->load(['author', 'ingredients', 'steps']);

        return view('recipes.show', compact('recipe'));
    }

    public function catalog(Request $request)
    {
        $keyword = $request->query('search') ?? $request->query('q');
        $selectedIngredients = array_filter((array) $request->query('ingredients', []));
        $extraIngredient = trim((string) $request->query('extra_ingredient', ''));

        $allIngredients = collect($selectedIngredients);
        if ($extraIngredient !== '') {
            $allIngredients->push($extraIngredient);
        }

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
            ->when($allIngredients->isNotEmpty(), function ($query) use ($allIngredients) {
                $query->where(function ($q) use ($allIngredients) {
                    foreach ($allIngredients as $bahan) {
                        $terms = collect(explode('/', $bahan))
                            ->map(fn($t) => trim($t))
                            ->filter();

                        $q->orWhereHas('ingredients', function ($ing) use ($terms) {
                            $ing->where(function ($sub) use ($terms) {
                                foreach ($terms as $term) {
                                    $sub->orWhere('ingredient_name', 'like', "%{$term}%");
                                }
                            });
                        });
                    }
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('recipes._grid', compact('recipes'))->render(),
                'count' => $recipes->total(),
            ]);
        }

        return view('recipes.catalog', compact('recipes', 'keyword', 'selectedIngredients', 'extraIngredient'));
    }
}
