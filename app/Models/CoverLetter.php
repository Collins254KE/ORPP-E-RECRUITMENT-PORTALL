<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoverLetter extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'cover_letter',
    ];

    /**
     * Relationship: A cover letter belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
