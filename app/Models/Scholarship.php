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
}