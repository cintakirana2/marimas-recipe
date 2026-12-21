<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\RecipeComment;
use Illuminate\Http\Request;

class RecipeInteractionController extends Controller
{
    public function toggleLike(Request $request, Recipe $recipe)
    {
        $user = $request->user();
        $existing = $recipe->likes()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $status = 'Like dihapus.';
        } else {
            $recipe->likes()->create(['user_id' => $user->id]);
            $status = 'Resep disukai!';
        }

        return back()->with('status', $status);
    }

    public function storeComment(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:1000'],
        ]);

        $recipe->comments()->create([
            'user_id' => $request->user()->id,
            'body' => trim($validated['body']),
        ]);

        return back()->with('status', 'Komentar berhasil dikirim!');
    }

    public function destroyComment(Request $request, RecipeComment $comment)
    {
        abort_unless($comment->user_id === $request->user()->id, 403);

        $comment->delete();

        return back()->with('status', 'Komentar dihapus.');
    }
}