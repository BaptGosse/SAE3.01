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
        'user_address',
        'user_city',
        'user_postal_code',
        'user_country',
        'user_medical_doc_path',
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

    // public function hasRole($role)
    // {
    //    return $this->roles->contains("role_name", $role);
    // }
    public function hasLicence()
    {
        return Member::where('user_id', $this->user_id)->count() > 0;
    }

    public function team($raceId)
    {
        return Team::where('user_id', $this->user_id)->where('race_id', $raceId)->get();
    }

    public function clubs(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Club::class, 'vik_member', 'user_id', 'club_id')
            ->withPivot('memb_license_number')
            ->withPivot('validated_status')
            ->withTimestamps();
    }

    public function ownedClubs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Club::class, 'user_id');
    }

    public function teams(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'vik_participates_in', 'user_id', 'team_id');
    }

    public function captainedTeams(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Team::class, 'user_id', 'user_id');
    }

    /**
     * Get raids organized by this user.
     */
    public function organizedRaids(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Raid::class, 'user_id', 'user_id');
    }

    /**
     * Get races managed by this user.
     */
    public function managedRaces(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Race::class, 'user_id', 'user_id');
    }

    public function club()
    {
        return $this->clubs()->limit(1);
    }

    public function hasRole(int|string $role): bool
    {
        if (is_int($role)) {
            return $this->roles()->where('vik_role.role_id', $role)->exists();
        }

        return $this->roles()->where('vik_role.role_name', $role)->exists();
    }

    /**
     * Check if user is a club manager.
     */
    public function isClubManager(): bool
    {
        return $this->hasRole(2);
    }

    /**
     * Check if the user owns the given club.
     */
    public function ownsClub(Club $club): bool
    {
        return $this->user_id === $club->user_id;
    }

    /**
     * Check if user is a raid organizer.
     */
    public function isRaidOrganizer(): bool
    {
        return $this->hasRole(3);
    }

    /**
     * Check if user is a race organizer.
     */
    public function isRaceOrganizer(): bool
    {
        return $this->hasRole(4);
    }

    /**
     * Check if user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole(1);
    }

    /**
     * Get all races the user is registered for.
     */
    public function registeredRaces(): \Illuminate\Support\Collection
    {
        return $this->teams()
            ->with('race')
            ->get()
            ->pluck('race')
            ->filter();
    }

    /**
     * Check if registering for a race would create a schedule conflict.
     *
     * @return array{hasConflict: bool, conflictingRaces: \Illuminate\Database\Eloquent\Collection}
     */
    public function hasScheduleConflict(Race $newRace): array
    {
        $registeredRaces = $this->registeredRaces();

        $conflictingRaces = $registeredRaces->filter(function (Race $existingRace) use ($newRace) {
            // Skip if it's the same race (don't compare with itself)
            if ($existingRace->race_id === $newRace->race_id) {
                return false;
            }

            // Skip if the race doesn't have start/end times
            if (! $existingRace->race_start || ! $existingRace->race_end || ! $newRace->race_start || ! $newRace->race_end) {
                return false;
            }

            // Two time periods overlap if: start1 < end2 AND start2 < end1
            return $existingRace->race_start < $newRace->race_end
                && $newRace->race_start < $existingRace->race_end;
        });

        return [
            'hasConflict' => $conflictingRaces->isNotEmpty(),
            'conflictingRaces' => $conflictingRaces,
        ];
    }

    /**
     * Check if the user is a participant in any team for the given race.
     * Returns true if the user is in vik_participates_in for any team in this race.
     */
    public function isParticipantInRace(int|string $raceId): bool
    {
        return $this->teams()
            ->where('vik_team.race_id', $raceId)
            ->exists();
    }
}
