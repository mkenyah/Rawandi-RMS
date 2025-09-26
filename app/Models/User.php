<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'role_id',
        'full_name',
        'username',
        'email',
        'contact',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes casts.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Boot method to set defaults when creating a user.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->email_verified_at)) {
                $user->email_verified_at = now();
            }
            if (empty($user->remember_token)) {
                $user->remember_token = Str::random(60);
            }
        });
    }

    // Relations
  
    // In User.php
public function role()
{
    return $this->belongsTo(Role::class);
}


    public function sales()
    {
        return $this->hasMany(Sale::class, 'user_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function inventoryLogs()
    {
        return $this->hasMany(InventoryLog::class, 'user_id');
    }
}
