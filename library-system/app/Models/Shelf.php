<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shelf extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'location',
        'capacity',
        'description',
    ];

    protected $casts = [
        'capacity' => 'integer',
    ];

    // Relationships
    public function books()
    {
        return $this->hasMany(Book::class);
    }

    // Accessors
    public function getBooksCountAttribute()
    {
        return $this->books()->count();
    }

    public function getAvailableSpaceAttribute()
    {
        return $this->capacity - $this->books_count;
    }

    public function getIsFull()
    {
        return $this->available_space <= 0;
    }
}
