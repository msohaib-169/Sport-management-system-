<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class League extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'sport_id',
        'status',
        'max_teams',
        'season',
        'rules',
        'image',
    ];

    protected $casts = [
        //
    ];

    protected $appends = [
        'imageUrl',
    ];

    /**
     * Get the full image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->attributes['image'] ?? null) {
            return asset('storage/' . $this->attributes['image']);
        }
        return null;
    }

    /**
     * Get the sport that the league belongs to.
     */
    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }

    /**
     * Get the teams in the league.
     */
    public function teams()
    {
        return $this->hasMany(Team::class);
    }
}
