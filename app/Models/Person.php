<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'age', 'pictures', 'location', 'bio'];

    protected $casts = [
        'pictures' => 'array',
    ];

    public function likesGiven()
    {
        return $this->hasMany(Like::class, 'liker_person_id');
    }

    public function likesReceived()
    {
        return $this->hasMany(Like::class, 'liked_person_id');
    }
}
