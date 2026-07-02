<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'location', 'status'];

    // TODO: Implement VenueAvailability model and migration if needed
    // public function availabilities()
    // {
    //     return $this->hasMany(VenueAvailability::class);
    // }
}
