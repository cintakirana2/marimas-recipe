<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecipeController extends Controller
{
    // Menampilkan resep yang sudah diterbitkan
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
                            $ing->where(
                                'ingredient_name',
                                'like',
                                "%{$keyword}%"
                            );
                        });
                });
            })
            ->latest()
            ->take(12)
            ->get();

        return view('recipes.index', compact('recipes', 'keyword'));
    }

    // Halaman upload resep
    public function create()
    {
        return view('recipes.create');
    }

    // Menyimpan resep baru
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return back()
                ->withInput()
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'prep_time' => ['nullable', 'integer', 'min:1'],
            'servings' => ['nullable', 'integer', 'min:1'],
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*' => ['required', 'string', 'max:255'],
            'steps' => ['required', 'array', 'min:1'],
            'steps.*' => ['required', 'string', 'max:1000'],
        ]);

        $file = $request->file('image');

        $filename = time() . '_' .
            Str::slug(
                pathinfo(
                    $file->getClientOriginalName(),
                    PATHINFO_FILENAME
                )
            ) .
            '.' . $file->getClientOriginalExtension();

        $directory = public_path('images/recipes');

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $file->move($directory, $filename);

        $imagePath = 'images/recipes/' . $filename;

        $slug = $this->generateUniqueSlug($validated['title']);

        try {
            DB::transaction(function () use (
                $validated,
                $imagePath,
                $slug
            ) {
                $recipe = Recipe::create([
                    'user_id' => Auth::id(),
                    'title' => $validated['title'],
                    'slug' => $slug,
                    'description' => $validated['description'],
                    'prep_time_minutes' => $validated['prep_time'] ?? 15,
                    'servings' => $validated['servings'] ?? 2,
                    'image' => $imagePath,
                    'is_published' => false,
                    'review_status' => 'pending_review',
                ]);

                $this->syncIngredientsAndSteps(
                    $recipe,
                    $validated['ingredients'],
                    $validated['steps']
                );
            });
        } catch (\Throwable $e) {
            $this->deleteRecipeImageFile($imagePath);
            throw $e;
        }

        return redirect()
            ->route('recipes.create')
            ->with(
                'pending_review',
                'Resep berhasil disimpan dan sedang menunggu review admin.'
            );
    }

    // Melihat detail resep
    public function show(Recipe $recipe)
    {
        $isOwner = Auth::check()
            && (int) $recipe->user_id === (int) Auth::id();

        // Resep yang belum terbit hanya boleh dilihat pemiliknya
        if (!$recipe->is_published && !$isOwner) {
            abort(404);
        }

        $recipe->load([
            'author',
            'ingredients',
            'steps',
            'comments.user'
        ]);

        return view('recipes.show', compact('recipe'));
    }

    // Halaman edit resep
    public function edit(Recipe $recipe)
    {
        $this->authorizeOwner($recipe);

        $recipe->load([
            'ingredients',
            'steps'
        ]);

        return view('recipes.create', compact('recipe'));
    }

    // Memperbarui resep
    public function update(Request $request, Recipe $recipe)
    {
        // Memastikan resep milik pengguna yang sedang login
        $this->authorizeOwner($recipe);

        $hasExistingImage = !empty($recipe->image)
            && file_exists(public_path($recipe->image));

        $removingExistingImage = $request->boolean('remove_image');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'prep_time' => ['nullable', 'integer', 'min:1'],
            'servings' => ['nullable', 'integer', 'min:1'],

            'image' => [
                $hasExistingImage && !$removingExistingImage
                    ? 'nullable'
                    : 'required',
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

        $oldImagePath = $recipe->image;
        $imagePath = $oldImagePath;
        $newImageUploaded = false;

        // Mengganti gambar jika pengguna mengunggah gambar baru
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $filename = time() . '_' .
                Str::slug(
                    pathinfo(
                        $file->getClientOriginalName(),
                        PATHINFO_FILENAME
                    )
                ) .
                '.' . $file->getClientOriginalExtension();

            $directory = public_path('images/recipes');

            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $file->move($directory, $filename);

            $imagePath = 'images/recipes/' . $filename;
            $newImageUploaded = true;

        } elseif ($removingExistingImage) {
            $imagePath = null;
        }

        // Mengambil status review sebelumnya
        $currentReviewStatus = $recipe->review_status
            ?: ((bool) $recipe->is_published
                ? 'approved'
                : 'pending_review');

        // Mengecek apakah resep sebelumnya sudah pernah terbit
        $wasPublished = (bool) $recipe->is_published
            || in_array(
                $currentReviewStatus,
                ['approved', 'published'],
                true
            );

        // Menentukan status setelah diedit
        if ($wasPublished) {
            $nextReviewStatus = 'pending_re_review';
        } else {
            $nextReviewStatus = $currentReviewStatus;
        }

        try {
            DB::transaction(function () use (
                $recipe,
                $validated,
                $imagePath,
                $nextReviewStatus
            ) {
                $recipe->update([
                    'title' => $validated['title'],
                    'description' => $validated['description'],

                    'prep_time_minutes' =>
                        $validated['prep_time']
                        ?? $recipe->prep_time_minutes
                        ?? 15,

                    'servings' =>
                        $validated['servings']
                        ?? $recipe->servings
                        ?? 2,

                    'image' => $imagePath,

                    // Resep tidak langsung ditayangkan
                    'is_published' => false,

                    'review_status' => $nextReviewStatus,

                    // Waktu terakhir resep diedit
                    'last_edited_at' => now(),
                ]);

                // Memperbarui bahan dan langkah resep
                $this->syncIngredientsAndSteps(
                    $recipe,
                    $validated['ingredients'],
                    $validated['steps']
                );
            });

        } catch (\Throwable $e) {
            if ($newImageUploaded) {
                $this->deleteRecipeImageFile($imagePath);
            }

            throw $e;
        }

        // Menghapus gambar lama jika gambar berhasil diganti atau dihapus
        if (
            $oldImagePath &&
            $oldImagePath !== $imagePath &&
            ($newImageUploaded || $removingExistingImage)
        ) {
            $this->deleteRecipeImageFile($oldImagePath);
        }

        // Pesan setelah resep diperbarui
        if ($wasPublished) {
            $message = 'Perubahan berhasil disimpan. Resep menunggu review ulang oleh admin.';
        } else {
            $message = 'Perubahan resep berhasil disimpan. Status review tetap dipertahankan.';
        }

        return redirect()
            ->route('profile.posts')
            ->with('recipe_status', $message);
    }

    // Menampilkan katalog resep
    public function catalog(Request $request)
    {
        $keyword = $request->query('search') ?? $request->query('q');

        $selectedIngredients = array_filter(
            (array) $request->query('ingredients', [])
        );

        $extraIngredient = trim(
            (string) $request->query('extra_ingredient', '')
        );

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
                            $ing->where(
                                'ingredient_name',
                                'like',
                                "%{$keyword}%"
                            );
                        });
                });
            })
            ->when(
                $allIngredients->isNotEmpty(),
                function ($query) use ($allIngredients) {
                    $query->where(function ($q) use ($allIngredients) {
                        foreach ($allIngredients as $bahan) {
                            $terms = collect(explode('/', $bahan))
                                ->map(fn ($t) => trim($t))
                                ->filter();

                            $q->orWhereHas(
                                'ingredients',
                                function ($ing) use ($terms) {
                                    $ing->where(
                                        function ($sub) use ($terms) {
                                            foreach ($terms as $term) {
                                                $sub->orWhere(
                                                    'ingredient_name',
                                                    'like',
                                                    "%{$term}%"
                                                );
                                            }
                                        }
                                    );
                                }
                            );
                        }
                    });
                }
            )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view(
                    'recipes._grid',
                    compact('recipes')
                )->render(),
                'count' => $recipes->total(),
            ]);
        }

        return view('recipes.catalog', compact(
            'recipes',
            'keyword',
            'selectedIngredients',
            'extraIngredient'
        ));
    }

    // Memastikan pengguna adalah pemilik resep
    private function authorizeOwner(Recipe $recipe): void
    {
        if (
            !Auth::check() ||
            (int) $recipe->user_id !== (int) Auth::id()
        ) {
            abort(
                403,
                'Anda tidak memiliki akses untuk mengedit resep ini.'
            );
        }
    }

    // Membuat slug unik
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

    // Menyimpan bahan dan langkah resep
    private function syncIngredientsAndSteps(
        Recipe $recipe,
        array $ingredients,
        array $steps
    ): void {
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

    // Menghapus file gambar resep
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
