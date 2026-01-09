<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Member Model
 *
 * Represents a user's membership in a sports club. This is a pivot model
 * that manages the many-to-many relationship between users and clubs,
 * including membership-specific data like license numbers and validation status.
 *
 * @property int $user_id The ID of the user who is a member
 * @property int $club_id The ID of the club the user belongs to
 * @property string|null $memb_license_number The member's sports federation license number
 * @property bool|null $validated_status Whether the membership has been validated by the club manager
 * @property \Illuminate\Support\Carbon|null $created_at Timestamp when the membership was created
 * @property \Illuminate\Support\Carbon|null $updated_at Timestamp when the membership was last updated
 */
class Member extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vik_member';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The primary key for the model.
     *
     * This is a composite primary key consisting of both club_id and user_id.
     *
     * @var array<int, string>
     */
    protected $primaryKey = ['club_id', 'user_id'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'club_id',
        'memb_license_number',
        'validated_status',
    ];

    /**
     * Get the user associated with this membership.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get the club associated with this membership.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Club>
     */
    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class, 'club_id', 'club_id');
    }
}
