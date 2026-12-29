<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $query = DB::table('quizzes');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $quizzes = $query->orderByDesc('id')->get();
        $totalQuizzes = DB::table('quizzes')->count();
        $activeQuizzes = DB::table('quizzes')->where('is_active', true)->count();
        $totalAttempts = DB::table('quiz_attempts')->count();

        return view('admin.kuis', compact(
            'quizzes',
            'totalQuizzes',
            'activeQuizzes',
            'totalAttempts'
        ));
    }

    public function storeAttempt(Request $request)
    {
        $validated = $request->validate([
            'variant' => ['nullable', 'string', 'max:120'],
            'character' => ['nullable', 'string', 'max:150'],
            'answers' => ['nullable', 'array'],
        ]);

        DB::table('quiz_attempts')->insert([
            'user_id' => Auth::id(),
            'variant' => $validated['variant'] ?? null,
            'character_title' => $validated['character'] ?? null,
            'answers' => isset($validated['answers']) ? json_encode($validated['answers']) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['ok' => true], 201);
    }
}