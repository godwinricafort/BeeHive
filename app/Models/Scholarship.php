<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'org',
        'amount',
        'deadline',
        'study',
        'gwa',
        'description',
        'is_active',
        'criteria',
        'benefits',
    ];

    /**
     * Get the users (applicants) for this scholarship.
     * We specify 'applications' because that is your actual table name.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'applications')
                    ->withPivot('status', 'created_at')
                    ->withTimestamps();
    }
}
