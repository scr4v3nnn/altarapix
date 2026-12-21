<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'icao'])]
class Airline extends Model
{
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }
}
