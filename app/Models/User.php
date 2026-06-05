<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Helper method untuk cek role
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    // Relasi ke bookmarks
    public function bookmarks()
    {
        return $this->belongsToMany(Book::class, 'bookmarks')->withTimestamps();
    }

    // Relasi ke reading history
    public function readingHistories()
    {
        return $this->hasMany(ReadingHistory::class);
    }

    // Relasi ke ratings
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function purchasedBooks()
    {
        return $this->belongsToMany(Book::class, 'book_purchases')
            ->withPivot(['price', 'purchased_at'])
            ->withTimestamps();
    }

    // Cek apakah user sudah bookmark buku tertentu
    public function hasBookmarked($bookId)
    {
        return $this->bookmarks()->where('book_id', $bookId)->exists();
    }

    public function hasPurchasedBook($bookId)
    {
        return $this->purchasedBooks()->where('book_id', $bookId)->exists();
    }
}
