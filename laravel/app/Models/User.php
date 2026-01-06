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
        'user_name',
        'user_email',
        'user_password',
        'user_birth_date',
        'user_phone',
        'user_meidcal_doc_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'user_password',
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
            'user_password' => 'hashed',
            'user_birth_date' => 'date',
        ];
    }

    /**
     * Get the password attribute for authentication.
     */
    public function getAuthPassword(): mixed
    {
        return $this->user_password;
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
    public function hasRole($role)
    {
        return $this->roles->contains("role_name", $role);
    }
    public function hasLicence()
    {
        return Member::where("user_id", $this->user_id)->count() >0;
    }

    public function team($raceId)
    {
        return Team::where("user_id", $this->user_id)->where("race_id", $raceId)->get();
    }

    public function clubs(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Club::class, 'vik_member', 'user_id', 'club_id')
            ->withPivot('memb_license_number')
            ->withTimestamps();
    }

    public function ownedClubs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Club::class, 'user_id');
    }
}
