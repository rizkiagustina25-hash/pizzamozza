<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SawCriteria;

class SawSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $criteriaData = [
            [
                'code' => 'C1',
                'name' => 'Total Terjual Perbulan',
                'type' => 'benefit',
                'weight' => 0.5117,
                'order' => 1,
            ],
            [
                'code' => 'C2',
                'name' => 'Rating Perbulan',
                'type' => 'benefit',
                'weight' => 0.2378,
                'order' => 2,
            ],
            [
                'code' => 'C3',
                'name' => 'Pemesanan Ulang',
                'type' => 'benefit',
                'weight' => 0.1725,
                'order' => 3,
            ],
            [
                'code' => 'C4',
                'name' => 'Harga',
                'type' => 'cost',
                'weight' => 0.0780,
                'order' => 4,
            ],
        ];

        foreach ($criteriaData as $c) {
            SawCriteria::updateOrCreate(['code' => $c['code']], $c);
        }
    }
}
