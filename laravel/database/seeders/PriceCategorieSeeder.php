<?php

namespace Database\Seeders;

use App\Models\PriceCategorie;
use Illuminate\Database\Seeder;

/**
 * Price Category Seeder
 *
 * Seeds age-based pricing tiers for races.
 * Different races can have different price categories based on participant age.
 *
 * Price Categories:
 * - Race 101: Youth (12-17) €15, Adult (18+) €25
 * - Race 201: All ages (16+) €40
 * - Race 301: All ages (15+) €20
 */
class PriceCategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates age-based pricing tiers for selected races.
     */
    public function run(): void
    {
        $priceCategories = [
            ['pric_id' => 1, 'race_id' => 101, 'pric_amount' => 15, 'pric_min_age' => 12, 'pric_max_age' => 17],
            ['pric_id' => 2, 'race_id' => 101, 'pric_amount' => 25, 'pric_min_age' => 18, 'pric_max_age' => 99],
            ['pric_id' => 3, 'race_id' => 201, 'pric_amount' => 40, 'pric_min_age' => 16, 'pric_max_age' => 99],
            ['pric_id' => 4, 'race_id' => 301, 'pric_amount' => 20, 'pric_min_age' => 15, 'pric_max_age' => 99],
        ];

        foreach ($priceCategories as $priceCategory) {
            PriceCategorie::create($priceCategory);
        }
    }
}
