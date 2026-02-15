<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'return_id',
        'amount',
        'status',
        'paid_date',
        'reason',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_date' => 'date',
    ];

    // Relationships
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function return()
    {
        return $this->belongsTo(ReturnBook::class);
    }

    // Scopes
    public function scopeUnpaid($query)
    {
        return $query->where('status', 'unpaid');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    // Methods
    public function markAsPaid()
    {
        $this->status = 'paid';
        $this->paid_date = now();
        $this->save();
    }

    public function waive()
    {
        $this->status = 'waived';
        $this->save();
    }
}
