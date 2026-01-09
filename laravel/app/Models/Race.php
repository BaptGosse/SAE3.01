<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Race Model
 *
 * Represents an individual race within a raid event. A race has specific rules including
 * age requirements, participant limits, difficulty level, pricing, and team configuration.
 * Teams register for races and must meet all age and participation requirements.
 *
 * @property int $race_id The unique identifier for the race
 * @property int $raid_id The ID of the raid this race belongs to
 * @property int|null $race_id_vik_allocate The ID linking to race type classification
 * @property string|null $user_id The ID of the user managing/organizing this race
 * @property string $race_name The name of the race
 * @property string|null $race_type The type/category of race
 * @property \Illuminate\Support\Carbon|null $race_start Start date/time of the race
 * @property \Illuminate\Support\Carbon|null $race_end End date/time of the race
 * @property int|null $race_min_participant Minimum number of participants per team
 * @property int|null $race_max_participant Maximum number of participants per team
 * @property string|null $race_difficulty Difficulty level (e.g., 'Facile', 'Moyen', 'Difficile', 'Expert')
 * @property float|null $race_licprice Additional price for licensed participants
 * @property string|null $race_address Location/address of the race
 * @property bool $race_puce Whether electronic timing chip is required
 * @property int|null $race_min_age Minimum age to participate
 * @property int|null $race_limit_age Age below which a guardian is required
 * @property int|null $race_major_age Age at which participants are fully independent
 * @property float|null $race_price_minor Price for minor participants
 * @property float|null $race_price_adult Price for adult participants
 * @property int|null $race_min_team Minimum number of teams
 * @property int|null $race_max_team Maximum number of teams
 * @property int|null $race_max_participant_team Maximum participants per team
 * @property float|null $race_meal_price Price for meal option
 * @property \Illuminate\Support\Carbon|null $created_at Timestamp when the race was created
 * @property \Illuminate\Support\Carbon|null $updated_at Timestamp when the race was last updated
 */
class Race extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vik_race';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'race_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'raid_id',
        'race_id_vik_allocate',
        'user_id',
        'race_name',
        'race_type',
        'race_start',
        'race_end',
        'race_min_participant',
        'race_max_participant',
        'race_difficulty',
        'race_licprice',
        'race_address',
        'race_puce',
        'race_min_age',
        'race_limit_age',
        'race_major_age',
        'race_price_minor',
        'race_price_adult',
        'race_min_team',
        'race_max_team',
        'race_max_participant_team',
        'race_meal_price',
        'race_id_vik_allocate',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'race_start' => 'datetime',
            'race_end' => 'datetime',
            'race_puce' => 'boolean',
            'race_licprice' => 'decimal:2',
            'race_meal_price' => 'decimal:2',
            'race_requires_chip' => 'boolean',
            'race_start_at' => 'datetime',
            'race_end_at' => 'datetime',
        ];
    }

    /**
     * Get the raid that this race belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Raid>
     */
    public function raid(): BelongsTo
    {
        return $this->belongsTo(Raid::class, 'raid_id', 'raid_id');
    }

    /**
     * Get the race type classification for this race.
     *
     * Links to the race type taxonomy (e.g., Marathon, Trail, Cycling).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<RaceType>
     */
    public function raceType(): BelongsTo
    {
        return $this->belongsTo(RaceType::class, 'race_id_vik_allocate', 'race_id');
    }

    /**
     * Get the user who organizes/manages this race.
     *
     * The organizer is typically a user with the race organizer role.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get all teams registered for this race.
     *
     * Teams are groups of participants competing together in the race.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Team>
     */
    public function teams(): HasMany
    {
        return $this->hasMany(Team::class, 'race_id', 'race_id');
    }

    /**
     * Get all price categories for this race.
     *
     * Price categories define different pricing tiers based on participant age ranges.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<PriceCategorie>
     */
    public function priceCategories(): HasMany
    {
        return $this->hasMany(PriceCategorie::class, 'race_id', 'race_id');
    }

    /**
     * Get the available difficulty levels for races.
     *
     * Returns an array of predefined difficulty options that can be assigned to races.
     *
     * @return array<int, string> Array of difficulty level labels
     */
    public static function getDifficulties(): array
    {
        return ['Facile', 'Moyen', 'Difficile', 'Expert', 'Élevé'];
    }

    /**
     * Get the user responsible for this race (alias for organizer).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get all pricing configurations for this race.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<RacePricing>
     */
    public function pricings(): HasMany
    {
        return $this->hasMany(RacePricing::class, 'race_id', 'race_id');
    }

    /**
     * Validate age rules for a team participating in this race.
     *
     * This method enforces complex age-based participation rules:
     *
     * 1. All participants must meet the minimum age requirement (race_min_age)
     * 2. Below race_limit_age: A guardian (18+ adult) must be linked to the minor
     * 3. Between race_limit_age and race_major_age: Guardian required OR must be licensed
     * 4. From race_major_age onwards: Free participation without restrictions
     *
     * If race_min_age is already 18+, guardian rules are skipped since all participants are adults.
     *
     * @param  \Illuminate\Support\Collection  $users  Collection of User models representing team participants
     * @param  array<string, string>  $responsibles  Associative array mapping [user_id => responsible_user_id] for minors with guardians
     * @return array{valid: bool, error: string|null} Array with validation result and error message if invalid
     */
    public function validateAgeRules($users, array $responsibles = []): array
    {
        // Ensure the team has at least one participant
        if ($users->isEmpty()) {
            return ['valid' => false, 'error' => 'L\'équipe doit contenir au moins un participant.'];
        }

        // Calculate participant ages at the time of the race
        $raceDate = $this->race_start;
        $ages = $users->map(function ($user) use ($raceDate) {
            $birthDate = \Carbon\Carbon::parse($user->user_birth_date);

            return [
                'user' => $user,
                'age' => $birthDate->diffInYears($raceDate),
                'has_licence' => $user->hasLicence(),
            ];
        });

        // Check minimum age requirement
        $tooYoung = $ages->filter(fn ($data) => $data['age'] < $this->race_min_age);
        if ($tooYoung->isNotEmpty()) {
            $names = $tooYoung->pluck('user.user_firstname')->join(', ');

            return ['valid' => false, 'error' => "Les participants suivants sont trop jeunes (âge minimum : {$this->race_min_age} ans) : {$names}"];
        }

        // If minimum age is already 18+, no need to check guardian rules (all are adults)
        if ($this->race_min_age >= 18) {
            return ['valid' => true, 'error' => null];
        }

        // If no specific age rules are defined, everything is OK
        if (! $this->race_limit_age && ! $this->race_major_age) {
            return ['valid' => true, 'error' => null];
        }

        // Collect user IDs of adults (18+) available in the team to serve as guardians
        $majorUserIds = $ages->filter(fn ($data) => $data['age'] >= 18)->pluck('user.user_id')->toArray();

        // Rule 1: Below race_limit_age => Linked guardian (18+) is mandatory
        if ($this->race_limit_age) {
            $minorsNeedingResponsible = $ages->filter(fn ($data) => $data['age'] < $this->race_limit_age);

            if ($minorsNeedingResponsible->isNotEmpty()) {
                $errors = [];

                foreach ($minorsNeedingResponsible as $minorData) {
                    $userId = $minorData['user']->user_id;
                    $responsibleId = $responsibles[$userId] ?? null;

                    // Check if the minor has a linked guardian
                    if (! $responsibleId) {
                        $errors[] = "{$minorData['user']->user_firstname} {$minorData['user']->user_name} ({$minorData['age']} ans) doit avoir un majeur responsable lié.";

                        continue;
                    }

                    // Verify that the guardian is indeed an adult (18+) on the team
                    if (! in_array($responsibleId, $majorUserIds)) {
                        $errors[] = "Le responsable de {$minorData['user']->user_firstname} {$minorData['user']->user_name} doit être un majeur (18+) participant à cette course.";
                    }
                }

                if (! empty($errors)) {
                    return [
                        'valid' => false,
                        'error' => implode(' ', $errors),
                    ];
                }
            }
        }

        // Rule 2: Between race_limit_age and race_major_age => License required if no guardian linked
        if ($this->race_limit_age && $this->race_major_age) {
            $inMiddleRange = $ages->filter(fn ($data) => $data['age'] >= $this->race_limit_age &&
                $data['age'] < $this->race_major_age
            );

            if ($inMiddleRange->isNotEmpty()) {
                $errors = [];

                foreach ($inMiddleRange as $data) {
                    $userId = $data['user']->user_id;
                    $responsibleId = $responsibles[$userId] ?? null;

                    // If no guardian linked AND no license => error
                    if (! $responsibleId && ! $data['has_licence']) {
                        $errors[] = "{$data['user']->user_firstname} {$data['user']->user_name} ({$data['age']} ans) doit soit avoir un majeur responsable lié, soit être licencié.";
                    }

                    // If a guardian is specified, verify they are an adult (18+)
                    if ($responsibleId && ! in_array($responsibleId, $majorUserIds)) {
                        $errors[] = "Le responsable de {$data['user']->user_firstname} {$data['user']->user_name} doit être un majeur (18+) participant à cette course.";
                    }
                }

                if (! empty($errors)) {
                    return [
                        'valid' => false,
                        'error' => implode(' ', $errors),
                    ];
                }
            }
        }

        return ['valid' => true, 'error' => null];
    }
}
