<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;

    protected $fillable = ['liker_person_id', 'liked_person_id', 'type'];

    public function liker()
    {
        return $this->belongsTo(Person::class, 'liker_person_id');
    }

    public function liked()
    {
        return $this->belongsTo(Person::class, 'liked_person_id');
    }
}
