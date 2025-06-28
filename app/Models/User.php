<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Check if user is an admin.
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a recruiter.
     *
     * @return bool
     */
    public function isRecruiter(): bool
    {
        return $this->role === 'recruiter';
    }

    /**
     * Get candidates created by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function candidatesCreated(): HasMany
    {
        return $this->hasMany(Candidate::class, 'created_by');
    }

    /**
     * Get candidates updated by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function candidatesUpdated(): HasMany
    {
        return $this->hasMany(Candidate::class, 'updated_by');
    }

    /**
     * Get job listings created by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jobListingsCreated(): HasMany
    {
        return $this->hasMany(JobListing::class, 'created_by');
    }

    /**
     * Get job listings updated by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jobListingsUpdated(): HasMany
    {
        return $this->hasMany(JobListing::class, 'updated_by');
    }

    /**
     * Get profiles created by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function profilesCreated(): HasMany
    {
        return $this->hasMany(Profile::class, 'created_by');
    }

    /**
     * Get profiles updated by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function profilesUpdated(): HasMany
    {
        return $this->hasMany(Profile::class, 'updated_by');
    }
}
