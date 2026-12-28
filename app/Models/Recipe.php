<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Recipe extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'prep_time_minutes',
        'cook_time_minutes',
        'servings',
        'image_url',
        'image',
        'is_published',
        'review_status',
        'last_edited_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'last_edited_at' => 'datetime',
    ];

    // Relasi pembuat resep
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi bahan resep
    public function ingredients(): HasMany
    {
        return $this->hasMany(RecipeIngredient::class)
            ->orderBy('sort_order');
    }

    // Relasi langkah memasak
    public function steps(): HasMany
    {
        return $this->hasMany(RecipeStep::class)
            ->orderBy('step_number');
    }

    // Relasi resep yang disimpan pengguna
    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_recipes')
            ->withTimestamps();
    }

    public function isSavedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $this->savedByUsers()
            ->where('user_id', $user->id)
            ->exists();
    }

    // Relasi like
    public function likes(): HasMany
    {
        return $this->hasMany(RecipeLike::class);
    }

    // Relasi komentar
    public function comments(): HasMany
    {
        return $this->hasMany(RecipeComment::class)
            ->latest();
    }

    public function isLikedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $this->likes()
            ->where('user_id', $user->id)
            ->exists();
    }

    // Label status resep
    public function getReviewStatusLabelAttribute(): string
    {
        return match ($this->review_status) {
            'pending_review' => 'Menunggu Review',
            'pending_re_review' => 'Menunggu Review Ulang',
            'approved' => 'Terbit',
            'rejected' => 'Ditolak',
            default => 'Belum Diperiksa',
        };
    }
}
