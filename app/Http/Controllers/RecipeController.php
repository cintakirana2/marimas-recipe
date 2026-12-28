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

        $slug = $this->generateUniqueSlug($validated['title']);

        DB::transaction(function () use ($validated, $imagePath, $slug) {
            $recipe = Recipe::create([
                'user_id' => Auth::id(),
                'title' => $validated['title'],
                'slug' => $slug,
                'description' => $validated['description'],
                'prep_time' => $validated['prep_time'] ?? 15,
                'servings' => $validated['servings'] ?? 2,
                'image' => $imagePath,
                'is_published' => false,
                'review_status' => 'pending_review',
            ]);

            $this->syncIngredientsAndSteps($recipe, $validated['ingredients'], $validated['steps']);
        });

        return redirect()
            ->route('recipes.create')
            ->with('pending_review', 'Resep berhasil disimpan dan sedang menunggu kajian admin sebelum tampil di katalog.');
    }

    public function show(Recipe $recipe)
    {
        $isOwner = Auth::check() && (int) $recipe->user_id === (int) Auth::id();

        if (!$recipe->is_published && !$isOwner) {
            abort(404);
        }

        $recipe->load(['author', 'ingredients', 'steps', 'comments.user']);

        return view('recipes.show', compact('recipe'));
    }

    public function edit(Recipe $recipe)
    {
        $this->authorizeOwner($recipe);

        $recipe->load(['ingredients', 'steps']);

        return view('recipes.edit', compact('recipe'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        $this->authorizeOwner($recipe);

        $hasExistingImage = !empty($recipe->image) && file_exists(public_path($recipe->image));
        $removingExistingImage = $request->boolean('remove_image');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'prep_time' => ['nullable', 'integer', 'min:1'],
            'servings' => ['nullable', 'integer', 'min:1'],
            'image' => [
                $hasExistingImage && !$removingExistingImage ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'remove_image' => ['nullable', 'boolean'],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*' => ['required', 'string', 'max:255'],
            'steps' => ['required', 'array', 'min:1'],
            'steps.*' => ['required', 'string', 'max:1000'],
        ]);

        $imagePath = $recipe->image;

        if ($request->hasFile('image')) {
            $this->deleteRecipeImageFile($recipe->image);
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/recipes'), $filename);
            $imagePath = 'images/recipes/' . $filename;
        } elseif ($removingExistingImage) {
            $this->deleteRecipeImageFile($recipe->image);
            $imagePath = null;
        }

        $wasPublished = (bool) $recipe->is_published;
        $nextReviewStatus = $wasPublished
            ? 'pending_re_review'
            : ($recipe->review_status ?: 'pending_review');

        DB::transaction(function () use ($recipe, $validated, $imagePath, $nextReviewStatus) {
            $recipe->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'prep_time' => $validated['prep_time'] ?? $recipe->prep_time ?? 15,
                'servings' => $validated['servings'] ?? $recipe->servings ?? 2,
                'image' => $imagePath,
                'is_published' => false,
                'review_status' => $nextReviewStatus,
                'last_edited_at' => now(),
            ]);

            $this->syncIngredientsAndSteps($recipe, $validated['ingredients'], $validated['steps']);
        });

        $message = $wasPublished
            ? 'Perubahan disimpan. Status resep kini Menunggu Review Ulang sebelum tampil kembali di katalog.'
            : 'Perubahan resep disimpan.';

        return redirect()
            ->route('recipes.saved')
            ->with('success', $message);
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

    private function authorizeOwner(Recipe $recipe): void
    {
        if (!Auth::check() || (int) $recipe->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit resep ini.');
        }
    }

    private function generateUniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'resep';
        $slug = $baseSlug;
        $counter = 2;

        while (Recipe::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function syncIngredientsAndSteps(Recipe $recipe, array $ingredients, array $steps): void
    {
        $recipe->ingredients()->delete();
        foreach (array_values($ingredients) as $index => $ingredient) {
            $trimmed = trim($ingredient);
            if ($trimmed !== '') {
                $recipe->ingredients()->create([
                    'ingredient_name' => $trimmed,
                    'sort_order' => $index + 1,
                ]);
            }
        }

        $recipe->steps()->delete();
        foreach (array_values($steps) as $index => $step) {
            $trimmed = trim($step);
            if ($trimmed !== '') {
                $recipe->steps()->create([
                    'step_number' => $index + 1,
                    'instruction' => $trimmed,
                ]);
            }
        }
    }

    private function deleteRecipeImageFile(?string $imagePath): void
    {
        if (!$imagePath) {
            return;
        }

        $fullPath = public_path($imagePath);
        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }
    }
}
