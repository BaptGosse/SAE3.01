<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'vik_user';

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'user_firstname',
        'user_lastname',
        'user_email',
        'user_pwd',
        'user_birthdate',
        'user_phone',
        'user_medical_certificate',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'user_pwd',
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
            'user_pwd' => 'hashed',
            'user_birthdate' => 'date',
        ];
    }

    /**
     * Get the password attribute for authentication.
     */
    public function getAuthPassword(): mixed
    {
        return $this->user_pwd;
    }

    /**
     * Get the email attribute for authentication.
     */
    public function getEmailForPasswordReset(): string
    {
        return $this->user_email;
    }

    public function roles(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'vik_has', 'user_id', 'role_id')
            ->withTimestamps();
    }

    public function clubs(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Club::class, 'vik_member', 'user_id', 'club_id')
            ->withPivot('license_number')
            ->withTimestamps();
    }

    public function ownedClubs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Club::class, 'user_id');
    }
}
