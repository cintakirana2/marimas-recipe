<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalRecipes' => Recipe::count(),
            'totalUsers' => User::count(),
            'totalSaved' => 0,
            'unreadNotifications' => 0,
            'recipes' => Recipe::latest()->take(10)->get(),
        ]);
    }

    public function users(Request $request)
    {
        $keyword = $request->query('search');

        $users = User::when($keyword, function ($query, $keyword) {
            $query->where('name', 'like', "%{$keyword}%")
                ->orWhere('email', 'like', "%{$keyword}%");
        })
            ->latest()
            ->paginate(15);

        return view('admin.users', compact('users'));
    }

    public function recipes(Request $request)
    {
        $keyword = $request->query('search');

        $recipes = Recipe::with('author')
            ->when($keyword, function ($query, $keyword) {
                $query->where('title', 'like', "%{$keyword}%")
                    ->orWhereHas('author', fn($q) => $q->where('name', 'like', "%{$keyword}%"));
            })
            ->latest()
            ->paginate(12);

        return view('admin.recipes', compact('recipes'));
    }

    public function createRecipe()
    {
        return view('admin.recipes-create');
    }

    public function storeRecipe(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'prep_time_minutes' => ['nullable', 'integer', 'min:0'],
            'cook_time_minutes' => ['nullable', 'integer', 'min:0'],
            'prep_time' => ['nullable', 'integer', 'min:1'],
            'servings' => ['nullable', 'integer', 'min:1'],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*' => ['required', 'string', 'max:255'],
            'steps' => ['required', 'array', 'min:1'],
            'steps.*' => ['required', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/recipes'), $filename);
            $imagePath = 'images/recipes/' . $filename;
        }

        $baseSlug = Str::slug($validated['title']) ?: 'resep';
        $slug = $baseSlug;
        $counter = 2;
        while (Recipe::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $prepTime = $validated['prep_time_minutes']
            ?? $validated['prep_time']
            ?? 15;

        $isPublished = $request->boolean('is_published');

            DB::transaction(function () use ($validated, $imagePath, $slug, $prepTime, $isPublished) {
                $recipe = Recipe::create([
                    'user_id' => Auth::id(),
                    'title' => $validated['title'],
                    'slug' => $slug,
                    'description' => $validated['description'] ?? '',
                    'prep_time' => $prepTime,
                    'servings' => $validated['servings'] ?? 2,
                    'image' => $imagePath,
                    'is_published' => $isPublished,
                ]);

            foreach (array_values($validated['ingredients']) as $index => $ingredient) {
                $recipe->ingredients()->create([
                    'ingredient_name' => trim($ingredient),
                    'sort_order' => $index + 1,
                ]);
            }

            foreach (array_values($validated['steps']) as $index => $step) {
                $recipe->steps()->create([
                    'step_number' => $index + 1,
                    'instruction' => trim($step),
                ]);
            }
        });

        return redirect()
            ->route('admin.recipes.index')
            ->with('success', 'Resep baru berhasil ditambahkan.');
    }
    public function createUser()
    {
        return view('admin.users-create'); // sesuaikan path foldernya jika berbeda
    }

     public function storeUser(Request $request)
        {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8'],
                'role' => ['required', 'in:user,admin'],
            ]);

            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            return redirect()->route('admin.users')->with('success', 'Pengguna baru berhasil ditambahkan.');
        }

    public function togglePublish(Recipe $recipe)
    {
        $nextPublished = !$recipe->is_published;
        $recipe->update(['is_published' => $nextPublished]);

        if ($nextPublished && $recipe->user_id) {
            UserNotification::create([
                'user_id'   => $recipe->user_id,
                'recipe_id' => $recipe->id,
                'type'      => 'approved',
                'title'     => 'Resep Kamu Disetujui!',
                'message'   => "Resep \"{$recipe->title}\" sudah lolos kajian admin dan sekarang tayang di katalog.",
            ]);
        }

        return back()->with('success', 'Status resep berhasil diperbarui.');
    }

    public function destroyRecipe(Recipe $recipe)
    {
        if ($recipe->image && file_exists(public_path($recipe->image))) {
            unlink(public_path($recipe->image));
        }

        $recipe->delete();

        return back()->with('success', 'Resep berhasil dihapus.');
    }

    public function kuis(Request $request)
    {
        $keyword = $request->query('search');

        $quizzes = collect();

        if ($keyword) {
            $quizzes = $quizzes->filter(function ($quiz) use ($keyword) {
                $title = is_array($quiz) ? ($quiz['title'] ?? '') : ($quiz->title ?? '');
                return stripos($title, $keyword) !== false;
            });
        }

        return view('admin.kuis', [
            'quizzes' => $quizzes,
            'totalQuizzes' => $quizzes->count(),
            'activeQuizzes' => 0,
            'totalAttempts' => 0,
        ]);
    }
}
