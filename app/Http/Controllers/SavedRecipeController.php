<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class SavedRecipeController extends Controller
{
    public function index(Request $request)
    {
        $recipes = $request->user()
            ->savedRecipes()
            ->with('author')
            ->withCount(['likes', 'comments', 'savedByUsers'])
            ->where('is_published', true)
            ->latest('saved_recipes.created_at')
            ->paginate(12)
            ->withQueryString();

        return view('recipes.saved', compact('recipes'));
    }

    public function toggle(Request $request, Recipe $recipe)
    {
        $user = $request->user();
        $exists = $user->savedRecipes()->where('recipe_id', $recipe->id)->exists();

        if ($exists) {
            $user->savedRecipes()->detach($recipe->id);
            $message = 'Resep dihapus dari daftar tersimpan.';
        } else {
            $user->savedRecipes()->attach($recipe->id);
            $message = 'Resep berhasil disimpan!';
        }

        return back()->with('status', $message);
    }
}
