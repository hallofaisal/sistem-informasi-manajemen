<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Str;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrow_code',
        'member_id',
        'book_id',
        'librarian_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'notes',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->borrow_code)) {
                $model->borrow_code = 'BRW-' . strtoupper(Str::random(10));
            }
        });
    }

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    // Relationships
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function librarian()
    {
        return $this->belongsTo(User::class, 'librarian_id');
    }

    public function return()
    {
        return $this->hasOne(ReturnBook::class);
    }

    // Scopes
    public function scopeBorrowed($query)
    {
        return $query->where('status', 'borrowed');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'borrowed')
            ->where('due_date', '<', now());
    }

    // Accessors
    public function getDaysLateAttribute()
    {
        if ($this->status !== 'borrowed') {
            return 0;
        }

        $dueDate = $this->due_date;
        $today = now();

        return $dueDate->isPast() ? $today->diffInDays($dueDate) : 0;
    }

    public function getIsOverdueAttribute()
    {
        return $this->status === 'borrowed' && $this->due_date->isPast();
    }
}
