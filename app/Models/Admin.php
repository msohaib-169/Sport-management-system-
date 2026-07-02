<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Model
{
    use HasFactory;
    
    protected $fillable = ['user_id', 'name', 'email', 'password', 'username', 'role'];
    
    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];
    
    public function user() 
    { 
        return $this->belongsTo(User::class); 
    }
    
    /**
     * Get the events created by this admin.
     */
    public function events()
    {
        return $this->hasMany(Event::class, 'admin_id', 'user_id');
    }
}