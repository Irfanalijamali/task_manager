<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Task;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // e.g., 'admin' or 'user'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationship: One User has many Tasks
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // Helper: Check if user is admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Helper: Check if user is normal user
    public function isUser()
    {
        return $this->role === 'user';
    }
}
