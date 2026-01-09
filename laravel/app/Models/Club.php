<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Club extends Model
{
    use HasFactory;

    protected $table = 'vik_club';

    protected $primaryKey = 'club_id';

    public $incrementing = false;

    protected $keyType = 'int';

    protected $fillable = [
        'club_id',
        'user_id',
        'club_name',
        'club_address',
        'club_postal_code',
        'club_contact_info',
        'club_website',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'vik_member', 'club_id', 'user_id')
            ->withPivot('memb_license_number', 'validated_status')
            ->withTimestamps();
    }
}
