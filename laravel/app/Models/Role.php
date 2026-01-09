<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Role Model
 *
 * Represents a user role in the application (e.g., Admin, Club Manager, Raid Organizer, Race Organizer).
 * Roles define user permissions and capabilities throughout the system.
 *
 * @property int $role_id The unique identifier for the role
 * @property string $role_name The name of the role (e.g., 'admin', 'club_manager')
 * @property \Illuminate\Support\Carbon|null $created_at Timestamp when the role was created
 * @property \Illuminate\Support\Carbon|null $updated_at Timestamp when the role was last updated
 */
class Role extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vik_role';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'role_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'role_name',
    ];

    /**
     * Get all users that have this role.
     *
     * This defines a many-to-many relationship with User through the 'vik_has' pivot table.
     * Roles can be assigned to multiple users, and users can have multiple roles.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<User>
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'vik_has', 'role_id', 'user_id')
            ->withTimestamps();
    }
}
