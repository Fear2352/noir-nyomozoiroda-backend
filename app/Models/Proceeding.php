<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proceeding extends Model
{
    protected $fillable = ['title', 'description', 'is_solved'];

    public function suspects() {
        return $this->hasMany(Suspect::class);
    }
}
