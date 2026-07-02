<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sport extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'category',
        'description',
        'rules',
        'equipment_needed',
        'max_players',
        'min_players'
    ];

    /**
     * Get the events for the sport.
     */
    public function events()
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Get the leagues for the sport.
     */
    public function leagues()
    {
        return $this->hasMany(League::class);
    }

    /**
     * Get the teams for the sport.
     */
    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    /**
     * Scope to get individual sports.
     */
    public function scopeIndividual($query)
    {
        return $query->where('type', 'individual');
    }

    /**
     * Scope to get team sports.
     */
    public function scopeTeam($query)
    {
        return $query->where('type', 'team');
    }

    /**
     * Scope to filter by sport type.
     */
    public function scopeByType($query, $type)
    {
        if ($type) {
            return $query->where('type', $type);
        }
        return $query;
    }

    /**
     * Scope to filter sports by category (excluding Athletics grouping).
     */
    public function scopeByCategory($query, $category)
    {
        if ($category) {
            return $query->where('category', $category);
        }
        return $query;
    }

    /**
     * Scope to get athletics sports.
     */
    public function scopeAthletics($query)
    {
        return $query->where('category', 'Athletics');
    }

    /**
     * Scope to get non-athletics individual sports.
     */
    public function scopeNonAthleticsIndividual($query)
    {
        return $query->where('type', 'individual')->where(function($q) {
            $q->whereNull('category')->orWhere('category', '!=', 'Athletics');
        });
    }

    /**
     * Scope to get all individual sports including athletics.
     */
    public function scopeAllIndividual($query)
    {
        return $query->where('type', 'individual');
    }

    /**
     * Scope to get all team sports.
     */
    public function scopeAllTeam($query)
    {
        return $query->where('type', 'team');
    }
}
