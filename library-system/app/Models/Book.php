<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'isbn',
        'title',
        'author',
        'publisher',
        'year',
        'pages',
        'language',
        'description',
        'cover_image',
        'barcode',
        'category_id',
        'shelf_id',
        'stock',
        'available',
        'is_available',
    ];

    protected $casts = [
        'year' => 'integer',
        'pages' => 'integer',
        'stock' => 'integer',
        'available' => 'integer',
        'is_available' => 'boolean',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function shelf()
    {
        return $this->belongsTo(Shelf::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class)->where('status', 'borrowed');
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where('available', '>', 0);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
            ->orWhere('author', 'like', "%{$search}%")
            ->orWhere('isbn', 'like', "%{$search}%")
            ->orWhere('barcode', 'like', "%{$search}%");
    }

    // Accessors
    public function getCoverUrlAttribute()
    {
        return $this->cover_image
            ? asset('storage/covers/' . $this->cover_image)
            : asset('images/no-cover.png');
    }

    public function getBorrowedCountAttribute()
    {
        return $this->stock - $this->available;
    }

    // Methods
    public function decreaseStock()
    {
        $this->available--;
        if ($this->available <= 0) {
            $this->is_available = false;
        }
        $this->save();
    }

    public function increaseStock()
    {
        $this->available++;
        $this->is_available = true;
        $this->save();
    }
}
