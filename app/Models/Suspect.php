<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suspect extends Model
{
    protected $fillable = ['name', 'danger_level', 'proceeding_id'];

    public function proceeding() {
        return $this->belongsTo(Proceeding::class);
    }
}
