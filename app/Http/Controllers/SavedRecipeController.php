<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class SavedRecipeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $recipes = Recipe::with('author')
            ->withCount(['likes', 'comments', 'savedByUsers'])
            ->whereHas('savedByUsers', function ($saved) use ($user) {
                $saved->where('users.id', $user->id);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('recipes.saved', compact('recipes'));
    }

    public function toggle(Request $request, Recipe $recipe)
    {
        $user = $request->user();

        $exists = $user->savedRecipes()
            ->where('recipe_id', $recipe->id)
            ->exists();

        if ($exists) {
            $user->savedRecipes()->detach($recipe->id);
            $message = 'Resep dihapus dari daftar tersimpan.';
        } else {
            $user->savedRecipes()->attach($recipe->id);
            $message = 'Resep berhasil disimpan!';
        }

        return redirect()
            ->route('recipes.saved')
            ->with('status', $message);
    }
}
