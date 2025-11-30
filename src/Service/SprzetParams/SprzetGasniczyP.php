<?php

namespace App\Service\SprzetParams;

class SprzetGasniczyP {
    public static function getParams() {
        return [
            // 'ZAS_AGREGATY' => 'SPRZET_SILNIKOWY', //mozliwosc wskazania innych parametrow z jakich korzystamy - po prostu skopiowanie tablicy
            'POMPY_POZARNICZE' => [
                'str' => [
                    '01' => ['label' => 'Nr seryjny pompy'],
                ], 
                'int' => [
                    '01' => ['label' => 'Typ silnika (2-suw, 4-suw)',],
                ], 
                'float' => [
                    '01' => ['label' => 'Wydajność', 'suffix' => 'l/h'],
                    
                ], 
                'layout' => [ 
                    [
                        'label' => 'Parametry ogólne',
                        'fields' => [
                            ['key' => 'str.01', 'col' => 6], 
                            ['key' => 'float.01', 'col' => 6], 
                            ['key' => 'int.01', 'col' => 6], 
                            ['widget' => 'space', 'col' => 6],
                        ],
                    ],
                    [
                        'label' => 'Parametry silnika',
                        'fields' => [
                            ['key' => 'ZAS_AGREGATY.str.04'], 
                            ['key' => 'ZAS_AGREGATY.str.03'],
                            ['key' => 'ZAS_AGREGATY.str.02', 'col' => 6],
                            ['key' => 'ZAS_AGREGATY.str.01', 'col' => 6],
                            ['key' => 'ZAS_AGREGATY.str.11', 'col' => 6],
                            ['key' => 'ZAS_AGREGATY.str.12', 'col' => 6],
                            ['widget' => 'line'],
                            ['key' => 'ZAS_AGREGATY.float.01', 'col' => 6],
                            ['key' => 'ZAS_AGREGATY.float.04', 'col' => 6],
                            ['key' => 'ZAS_AGREGATY.float.02', 'col' => 6],
                            ['key' => 'ZAS_AGREGATY.float.03', 'col' => 6],
                            ['key' => 'ZAS_AGREGATY.float.05', 'col' => 6],
                            ['widget' => 'space', 'col' => 6],
                        ],
                    ],
                ],
            ],
        ];
    }
}

