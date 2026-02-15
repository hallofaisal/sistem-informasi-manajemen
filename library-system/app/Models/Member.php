<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'member_code',
        'student_id',
        'join_date',
        'expired_date',
        'status',
        'max_borrow',
        'current_borrow',
        'total_fines',
    ];

    protected $casts = [
        'join_date' => 'date',
        'expired_date' => 'date',
        'max_borrow' => 'integer',
        'current_borrow' => 'integer',
        'total_fines' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class)->where('status', 'borrowed');
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function unpaidFines()
    {
        return $this->hasMany(Fine::class)->where('status', 'unpaid');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('expired_date', '<', now());
    }

    // Accessors
    public function getIsExpiredAttribute()
    {
        return $this->expired_date && $this->expired_date->isPast();
    }

    public function getCanBorrowAttribute()
    {
        return $this->status === 'active'
            && !$this->is_expired
            && $this->current_borrow < $this->max_borrow
            && $this->unpaidFines()->sum('amount') == 0;
    }

    // Methods
    public function increaseBorrowCount()
    {
        $this->current_borrow++;
        $this->save();
    }

    public function decreaseBorrowCount()
    {
        $this->current_borrow--;
        $this->save();
    }
}
