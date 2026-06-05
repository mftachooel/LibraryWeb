<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'source', 'google_books_id', 'author', 'description',
        'cover', 'pdf_file', 'google_preview_link', 'google_info_link', 'google_thumbnail',
        'category_id', 'views', 'downloads', 'access_type', 'price',
    ];

    protected static function booted(): void
    {
        static::saving(function (Book $book) {
            if ($book->isDirty('title') || blank($book->slug)) {
                $book->slug = static::generateUniqueSlug($book->title, $book->id);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bookmarks()
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    public function readingHistories()
    {
        return $this->hasMany(ReadingHistory::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function purchases()
    {
        return $this->belongsToMany(User::class, 'book_purchases')
            ->withPivot(['price', 'purchased_at'])
            ->withTimestamps();
    }

    public function getAverageRatingAttribute()
    {
        return round($this->ratings()->avg('rating') ?? 0, 1);
    }

    public function getCoverUrlAttribute(): ?string
    {
        if ($this->source === 'google_books' && $this->google_thumbnail) {
            return $this->google_thumbnail;
        }

        return $this->cover ? Storage::url($this->cover) : null;
    }

    public function getPdfUrlAttribute(): ?string
    {
        return $this->pdf_file ? Storage::url($this->pdf_file) : null;
    }

    public function getPreviewUrlAttribute(): ?string
    {
        if ($this->source === 'google_books') {
            return $this->google_preview_link;
        }

        return $this->pdf_url;
    }

    public function getIsGoogleBookAttribute(): bool
    {
        return $this->source === 'google_books' && filled($this->google_books_id);
    }

    public function getIsPaidAttribute(): bool
    {
        return $this->access_type === 'paid' && $this->price > 0;
    }

    public function getFormattedPriceAttribute(): string
    {
        return $this->is_paid ? 'Rp '.number_format($this->price, 0, ',', '.') : 'Gratis';
    }

    public function canBeAccessedBy(?User $user): bool
    {
        if (! $this->is_paid) {
            return true;
        }

        if (! $user) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->hasPurchasedBook($this->id);
    }

    public function incrementViews(): void
    {
        $this->increment('views');
    }

    protected static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (static::query()
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
