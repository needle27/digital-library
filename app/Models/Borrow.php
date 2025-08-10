<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrow extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'book_id', 'borrow_date', 'return_date', 'status'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
    protected static function booted()
{
    static::creating(function ($borrow) {
        if (empty($borrow->return_date) && !empty($borrow->borrow_date)) {
            $borrow->return_date = \Carbon\Carbon::parse($borrow->borrow_date)->addDays(14);
        }
    });
}
}
