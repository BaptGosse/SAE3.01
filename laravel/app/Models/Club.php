<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Club Model
 *
 * Represents a sports club/organization in the application. Clubs are managed by club managers
 * and can have multiple members with sports federation licenses. Clubs can also organize raids.
 *
 * @property int $club_id The unique identifier for the club
 * @property string $user_id The ID of the user who owns/manages this club
 * @property string $club_name The name of the club
 * @property string|null $club_address The physical address of the club
 * @property string|null $club_postal_code The postal/zip code of the club
 * @property string|null $club_contact_info Contact information for the club (email, phone, etc.)
 * @property string|null $club_website The club's website URL
 * @property \Illuminate\Support\Carbon|null $created_at Timestamp when the club was created
 * @property \Illuminate\Support\Carbon|null $updated_at Timestamp when the club was last updated
 */
class Club extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vik_club';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'club_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'club_name',
        'club_address',
        'club_postal_code',
        'club_contact_info',
        'club_website',
    ];

    /**
     * Get the user who owns/manages this club.
     *
     * The owner is typically a user with the club manager role who created and manages the club.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get all members of this club.
     *
     * This defines a many-to-many relationship with User through the 'vik_member' pivot table.
     * Members are users who have registered with the club and have a sports federation license.
     * The pivot table includes the member's license number.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<User>
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'vik_member', 'club_id', 'user_id')
            ->withPivot('memb_license_number')
            ->withTimestamps();
    }
}
