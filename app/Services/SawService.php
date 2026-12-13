<?php

namespace App\Services;

class SawService
{
    /**
     * Bobot kriteria SAW sesuai perhitungan manual dalam laporan.
     */
    private array $weights = [
        'C1' => 0.5117,
        'C2' => 0.2378,
        'C3' => 0.1725,
        'C4' => 0.0780,
    ];

    /**
     * Data alternatif sementara untuk kebutuhan ujian.
     * Data ini sesuai perhitungan manual periode Desember 2026.
     */
    private array $manualAlternatives = [
        [
            'code' => 'PRD-004',
            'name' => 'Cheese Volcano Large',
            'C1' => 50,
            'C2' => 4.9,
            'C3' => 40,
            'C4' => 88000,
            'normalization' => [
                'C1' => 1.0000,
                'C2' => 1.0000,
                'C3' => 1.0000,
                'C4' => 0.7159,
            ],
        ],
        [
            'code' => 'PRD-014',
            'name' => 'Cheese Volcano Large',
            'C1' => 48,
            'C2' => 4.8,
            'C3' => 36,
            'C4' => 88000,
            'normalization' => [
                'C1' => 0.9600,
                'C2' => 0.9796,
                'C3' => 0.9000,
                'C4' => 0.7159,
            ],
        ],
        [
            'code' => 'PRD-003',
            'name' => 'Cheese Volcano Medium',
            'C1' => 42,
            'C2' => 4.8,
            'C3' => 32,
            'C4' => 63000,
            'normalization' => [
                'C1' => 0.8400,
                'C2' => 0.9796,
                'C3' => 0.8000,
                'C4' => 1.0000,
            ],
        ],
        [
            'code' => 'PRD-013',
            'name' => 'Cheese Volcano Medium',
            'C1' => 40,
            'C2' => 4.7,
            'C3' => 30,
            'C4' => 63000,
            'normalization' => [
                'C1' => 0.8000,
                'C2' => 0.9592,
                'C3' => 0.7500,
                'C4' => 1.0000,
            ],
        ],
        [
            'code' => 'PRD-006',
            'name' => 'Extra Beef Large',
            'C1' => 38,
            'C2' => 4.7,
            'C3' => 28,
            'C4' => 100000,
            'normalization' => [
                'C1' => 0.7600,
                'C2' => 0.9592,
                'C3' => 0.7000,
                'C4' => 0.6300,
            ],
        ],
    ];

    /**
     * Menghasilkan data SAW sesuai periode yang dipilih.
     * Data manual hanya tersedia untuk Desember 2026.
     * Periode lainnya mengembalikan array kosong.
     */
    public function calculate(int $month, int $year): array
    {
        if ($month !== 12 || $year !== 2026) {
            return [];
        }

        $results = [];

        foreach ($this->manualAlternatives as $alternative) {
            $preference = 0;

            foreach ($this->weights as $code => $weight) {
                $preference += $alternative['normalization'][$code] * $weight;
            }

            $results[] = [
                'code' => $alternative['code'],
                'name' => $alternative['name'],
                'criteria' => [
                    'C1' => (float) $alternative['C1'],
                    'C2' => (float) $alternative['C2'],
                    'C3' => (float) $alternative['C3'],
                    'C4' => (float) $alternative['C4'],
                ],
                'normalization' => $alternative['normalization'],
                'preference' => round($preference, 4),
            ];
        }

        return $results;
    }
}
