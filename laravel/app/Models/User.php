<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model
 *
 * Represents a user in the application. Users can have multiple roles (admin, club manager,
 * raid organizer, race organizer) and can participate in races, manage clubs, and organize events.
 * This model extends Laravel's Authenticatable to provide authentication functionality.
 *
 * @property string $user_id The unique identifier for the user (UUID)
 * @property string $user_firstname The user's first name
 * @property string $user_name The user's last name
 * @property string $user_email The user's email address (used for authentication)
 * @property string $user_password The user's hashed password
 * @property \Illuminate\Support\Carbon|null $user_birth_date The user's date of birth
 * @property string|null $user_phone The user's phone number
 * @property string|null $user_address The user's street address
 * @property string|null $user_city The user's city
 * @property string|null $user_postal_code The user's postal/zip code
 * @property string|null $user_country The user's country
 * @property string|null $user_medical_doc_path Path to the user's medical certificate document
 * @property string|null $remember_token Token for "remember me" functionality
 * @property \Illuminate\Support\Carbon|null $created_at Timestamp when the user was created
 * @property \Illuminate\Support\Carbon|null $updated_at Timestamp when the user was last updated
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vik_user';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'user_id';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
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
     *
     * Overrides the default getAuthPassword method to use the custom
     * user_password column instead of Laravel's default 'password' column.
     *
     * @return mixed The hashed password for authentication
     */
    public function getAuthPassword(): mixed
    {
        return $this->user_password;
    }

    /**
     * Get the email attribute for password reset.
     *
     * Overrides the default getEmailForPasswordReset method to use the custom
     * user_email column instead of Laravel's default 'email' column.
     *
     * @return string The user's email address
     */
    public function getEmailForPasswordReset(): string
    {
        return $this->user_email;
    }

    /**
     * Get all roles assigned to this user.
     *
     * This defines a many-to-many relationship with Role through the 'vik_has' pivot table.
     * Users can have multiple roles (e.g., club manager and raid organizer simultaneously).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Role>
     */
    public function roles(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'vik_has', 'user_id', 'role_id')
            ->withTimestamps();
    }

    /**
     * Check if the user has a sports federation license.
     *
     * A user is considered licensed if they are a member of at least one club
     * with a valid license number.
     *
     * @return bool True if the user has a license, false otherwise
     */
    public function hasLicence()
    {
        return Member::where('user_id', $this->user_id)->count() > 0;
    }

    /**
     * Get the teams this user captains for a specific race.
     *
     * Returns all teams where this user is the captain (creator) for the given race.
     *
     * @param  int|string  $raceId  The ID of the race
     * @return \Illuminate\Database\Eloquent\Collection<Team> Collection of teams
     */
    public function team($raceId)
    {
        return Team::where('user_id', $this->user_id)->where('race_id', $raceId)->get();
    }

    /**
     * Get all clubs this user is a member of.
     *
     * This defines a many-to-many relationship with Club through the 'vik_member' pivot table.
     * Includes the member's license number in the pivot data.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Club>
     */
    public function clubs(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Club::class, 'vik_member', 'user_id', 'club_id')
            ->withPivot('memb_license_number')
            ->withTimestamps();
    }

    /**
     * Get all clubs owned/managed by this user.
     *
     * A user can create and manage multiple clubs as a club manager.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Club>
     */
    public function ownedClubs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Club::class, 'user_id');
    }

    /**
     * Get all teams this user is participating in.
     *
     * This defines a many-to-many relationship with Team through the 'vik_participates_in' pivot table.
     * Includes teams where the user is a participant (not necessarily the captain).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Team>
     */
    public function teams(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'vik_participates_in', 'user_id', 'team_id');
    }

    /**
     * Get all teams where this user is the captain.
     *
     * Returns teams created and owned by this user (where user is the team captain).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Team>
     */
    public function captainedTeams(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Team::class, 'user_id', 'user_id');
    }

    /**
     * Get all raids organized by this user.
     *
     * Raid organizers can create and manage sporting event raids.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Raid>
     */
    public function organizedRaids(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Raid::class, 'user_id', 'user_id');
    }

    /**
     * Get all races managed by this user.
     *
     * Race organizers can create and manage individual races within raids.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Race>
     */
    public function managedRaces(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Race::class, 'user_id', 'user_id');
    }

    /**
     * Get the first club this user belongs to.
     *
     * Helper method to retrieve the user's primary club (if any).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Club>
     */
    public function club()
    {
        return $this->clubs()->limit(1);
    }

    /**
     * Check if the user has a specific role.
     *
     * Can check by role ID (integer) or role name (string).
     *
     * @param  int|string  $role  The role ID or role name to check
     * @return bool True if the user has the specified role, false otherwise
     */
    public function hasRole(int|string $role): bool
    {
        if (is_int($role)) {
            return $this->roles()->where('vik_role.role_id', $role)->exists();
        }

        return $this->roles()->where('vik_role.role_name', $role)->exists();
    }

    /**
     * Check if the user is a club manager.
     *
     * Club managers (role ID 2) can create and manage sports clubs and their members.
     *
     * @return bool True if user is a club manager, false otherwise
     */
    public function isClubManager(): bool
    {
        return $this->hasRole(2);
    }

    /**
     * Check if the user owns the given club.
     *
     * Verifies if this user is the creator/owner of the specified club.
     *
     * @param  Club  $club  The club to check ownership for
     * @return bool True if user owns the club, false otherwise
     */
    public function ownsClub(Club $club): bool
    {
        return $this->user_id === $club->user_id;
    }

    /**
     * Check if the user is a raid organizer.
     *
     * Raid organizers (role ID 3) can create and manage sporting event raids.
     *
     * @return bool True if user is a raid organizer, false otherwise
     */
    public function isRaidOrganizer(): bool
    {
        return $this->hasRole(3);
    }

    /**
     * Check if the user is a race organizer.
     *
     * Race organizers (role ID 4) can create and manage individual races within raids.
     *
     * @return bool True if user is a race organizer, false otherwise
     */
    public function isRaceOrganizer(): bool
    {
        return $this->hasRole(4);
    }

    /**
     * Check if the user is an administrator.
     *
     * Administrators (role ID 1) have full access to all system features.
     *
     * @return bool True if user is an admin, false otherwise
     */
    public function isAdmin(): bool
    {
        return $this->hasRole(1);
    }

    /**
     * Get all races the user is registered for.
     *
     * Returns a collection of races where the user is part of a team (as captain or participant).
     *
     * @return \Illuminate\Support\Collection<Race> Collection of races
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
     * Analyzes the user's existing race registrations to determine if the new race
     * would overlap with any already registered races. Two races conflict if their
     * start/end times overlap (start1 < end2 AND start2 < end1).
     *
     * @param  Race  $newRace  The race to check for conflicts
     * @return array{hasConflict: bool, conflictingRaces: \Illuminate\Database\Eloquent\Collection} Array containing conflict status and list of conflicting races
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
     *
     * Checks if the user is in the vik_participates_in pivot table for any team
     * associated with the specified race (either as captain or regular participant).
     *
     * @param  int|string  $raceId  The ID of the race to check
     * @return bool True if the user is participating in the race, false otherwise
     */
    public function isParticipantInRace(int|string $raceId): bool
    {
        return $this->teams()
            ->where('vik_team.race_id', $raceId)
            ->exists();
    }
}
