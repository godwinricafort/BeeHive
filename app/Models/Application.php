<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'scholarship_id', 'status'];

    // Relationship: An application belongs to a Student (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: An application belongs to a Scholarship
    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }
}