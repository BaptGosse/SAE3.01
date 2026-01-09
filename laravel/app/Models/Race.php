<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Race extends Model
{
    use HasFactory;

    protected $table = 'vik_race';

    protected $primaryKey = 'race_id';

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
        'race_id_vik_allocate'
    ];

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

    public function raid(): BelongsTo
    {
        return $this->belongsTo(Raid::class, 'raid_id', 'raid_id');
    }

    public function raceType(): BelongsTo
    {
        return $this->belongsTo(RaceType::class, 'race_id_vik_allocate', 'race_id');
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class, 'race_id', 'race_id');
    }

    public function priceCategories(): HasMany
    {
        return $this->hasMany(PriceCategorie::class, 'race_id', 'race_id');
    }

    public static function getDifficulties(): array
    {
        return ['Facile', 'Moyen', 'Difficile', 'Expert', 'Élevé'];
    }

    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function pricings(): HasMany
    {
        return $this->hasMany(RacePricing::class, 'race_id', 'race_id');
    }

    /**
     * Valide les règles d'âge pour une équipe
     *
     * Règles :
     * - En dessous de race_limit_age : Un majeur (18+) doit être lié au mineur
     * - Entre race_limit_age et race_major_age : Majeur non obligatoire SI licencié
     * - À partir de race_major_age : Participation libre
     *
     * @param  \Illuminate\Support\Collection  $users  Collection d'utilisateurs (User)
     * @param  array  $responsibles  Tableau associatif [user_id => responsible_user_id]
     * @return array ['valid' => bool, 'error' => string|null, 'minors_needing_responsible' => array]
     */
    public function validateAgeRules($users, array $responsibles = []): array
    {
        if ($users->isEmpty()) {
            return ['valid' => false, 'error' => 'L\'équipe doit contenir au moins un participant.'];
        }

        // Calculer les âges des participants au moment de la course
        $raceDate = $this->race_start;
        $ages = $users->map(function ($user) use ($raceDate) {
            $birthDate = \Carbon\Carbon::parse($user->user_birth_date);

            return [
                'user' => $user,
                'age' => $birthDate->diffInYears($raceDate),
                'has_licence' => $user->hasLicence(),
            ];
        });

        // Vérifier l'âge minimum
        $tooYoung = $ages->filter(fn ($data) => $data['age'] < $this->race_min_age);
        if ($tooYoung->isNotEmpty()) {
            $names = $tooYoung->pluck('user.user_firstname')->join(', ');

            return ['valid' => false, 'error' => "Les participants suivants sont trop jeunes (âge minimum : {$this->race_min_age} ans) : {$names}"];
        }

        // Si l'âge minimum est déjà >= 18, pas besoin de vérifier les règles de majeur
        if ($this->race_min_age >= 18) {
            return ['valid' => true, 'error' => null];
        }

        // Si pas de règles d'âge spécifiques, tout est OK
        if (! $this->race_limit_age && ! $this->race_major_age) {
            return ['valid' => true, 'error' => null];
        }

        // Collecter les user_ids des majeurs disponibles dans l'équipe
        $majorUserIds = $ages->filter(fn ($data) => $data['age'] >= 18)->pluck('user.user_id')->toArray();

        // Règle 1 : En dessous de race_limit_age => Majeur lié obligatoire
        if ($this->race_limit_age) {
            $minorsNeedingResponsible = $ages->filter(fn ($data) => $data['age'] < $this->race_limit_age);

            if ($minorsNeedingResponsible->isNotEmpty()) {
                $errors = [];

                foreach ($minorsNeedingResponsible as $minorData) {
                    $userId = $minorData['user']->user_id;
                    $responsibleId = $responsibles[$userId] ?? null;

                    // Vérifier si le mineur a un majeur lié
                    if (! $responsibleId) {
                        $errors[] = "{$minorData['user']->user_firstname} {$minorData['user']->user_name} ({$minorData['age']} ans) doit avoir un majeur responsable lié.";

                        continue;
                    }

                    // Vérifier que le responsable est bien un majeur de l'équipe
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

        // Règle 2 : Entre race_limit_age et race_major_age => Licence obligatoire si pas de majeur lié
        if ($this->race_limit_age && $this->race_major_age) {
            $inMiddleRange = $ages->filter(fn ($data) => $data['age'] >= $this->race_limit_age &&
                $data['age'] < $this->race_major_age
            );

            if ($inMiddleRange->isNotEmpty()) {
                $errors = [];

                foreach ($inMiddleRange as $data) {
                    $userId = $data['user']->user_id;
                    $responsibleId = $responsibles[$userId] ?? null;

                    // Si pas de majeur lié ET pas de licence => erreur
                    if (! $responsibleId && ! $data['has_licence']) {
                        $errors[] = "{$data['user']->user_firstname} {$data['user']->user_name} ({$data['age']} ans) doit soit avoir un majeur responsable lié, soit être licencié.";
                    }

                    // Si un responsable est indiqué, vérifier qu'il est majeur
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
