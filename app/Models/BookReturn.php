<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookReturn extends Model
{
    protected $fillable = ['borrowing_id', 'return_date', 'fine', 'notes'];

    protected $casts = [
        'return_date' => 'date',
        'fine' => 'integer',
    ];

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }
}
