<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use  HasFactory, Notifiable;

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'password',
        'role',
        'avatar'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function Outlet()
    {

        return $this->hasOne(Outlet::class, '_id', 'outlet_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isSupperAdmin()
    {
        return $this->role === 'supperadmin';
    }

    public function isFranchisee()
    {
        return $this->role === 'franchisee';
    }

    public function isRetailer()
    {
        return $this->role === 'retailer';
    }

    public function isStaff()
    {
        return $this->role === 'staff';
    }

    public function isEmployee()
    {
        return $this->role === 'employee';
    }

    public function isDistributor()
    {
        return $this->role === 'distributor';
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
