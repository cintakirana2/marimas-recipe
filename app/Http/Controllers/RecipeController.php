<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->query('search') ?? $request->query('q');

        $recipes = Recipe::with('author')
        ->withCount(['likes', 'comments', 'savedByUsers'])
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

    public function create()
    {
        return view('recipes.create');
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return back()
                ->withInput()
                ->with('error', 'Simpan resep memerlukan akun. Buat akun atau login terlebih dahulu sebelum menyimpan resep.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'prep_time' => ['nullable', 'integer', 'min:1'],
            'servings' => ['nullable', 'integer', 'min:1'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*' => ['required', 'string', 'max:255'],
            'steps' => ['required', 'array', 'min:1'],
            'steps.*' => ['required', 'string', 'max:1000'],
        ]);

        $file = $request->file('image');
        $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/recipes'), $filename);
        $imagePath = 'images/recipes/' . $filename;

        $baseSlug = Str::slug($validated['title']) ?: 'resep';
        $slug = $baseSlug;
        $counter = 2;
        while (Recipe::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $recipe = DB::transaction(function () use ($validated, $imagePath, $slug) {
            $recipe = Recipe::create([
                'user_id' => Auth::id(),
                'title' => $validated['title'],
                'slug' => $slug,
                'description' => $validated['description'],
                'prep_time' => $validated['prep_time'] ?? 15,
                'servings' => $validated['servings'] ?? 2,
                'image' => $imagePath,
                'is_published' => false,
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

            return $recipe;
        });

        return redirect()
            ->route('recipes.create')
            ->with('pending_review', 'Resep kamu berhasil dikirim dan sedang dikaji admin sebelum ditampilkan ke katalog.');
    }

    public function show(Recipe $recipe)
    {
        abort_unless($recipe->is_published, 404);

        $recipe->load(['author', 'ingredients', 'steps', 'comments.user']);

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
        ->withCount(['likes', 'comments', 'savedByUsers'])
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
