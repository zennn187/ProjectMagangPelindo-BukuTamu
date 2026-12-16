<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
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
     * @var list<string>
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
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string',
        ];
    }

    /**
     * Check whether the user has the given role.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function visitSource(): ?string
    {
        return match ($this->role) {
            'receptionist' => Visit::SOURCE_KIOSK,
            'security' => Visit::SOURCE_GATE,
            default => null,
        };
    }

    public function isOperator(): bool
    {
        return in_array($this->role, ['admin', 'receptionist', 'security'], true);
    }
}
