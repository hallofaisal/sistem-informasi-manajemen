<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnBook extends Model
{
    use HasFactory;

    protected $table = 'returns';

    protected $fillable = [
        'borrowing_id',
        'librarian_id',
        'return_date',
        'days_late',
        'fine_amount',
        'book_condition',
        'damage_fine',
        'total_fine',
        'notes',
    ];

    protected $casts = [
        'return_date' => 'date',
        'days_late' => 'integer',
        'fine_amount' => 'decimal:2',
        'damage_fine' => 'decimal:2',
        'total_fine' => 'decimal:2',
    ];

    // Relationships
    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function librarian()
    {
        return $this->belongsTo(User::class, 'librarian_id');
    }

    public function fine()
    {
        return $this->hasOne(Fine::class);
    }

    // Methods
    public function calculateFine($finePerDay = 1000)
    {
        $lateFine = $this->days_late * $finePerDay;
        $this->fine_amount = $lateFine;
        $this->total_fine = $lateFine + $this->damage_fine;
        $this->save();

        return $this->total_fine;
    }
}
