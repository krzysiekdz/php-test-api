<?php

namespace App\Service\SprzetParams;



class SprzetMedycznyP {
    public static function getParams() {
        return [
            'BUTLE_TLENOWE' => [
                'layout' => [ 
                    [
                        'label' => 'Parametry butli',
                        'fields' => [
                            ['key' => 'BUTLE_POWIETRZNE.float.03', 'col' => 6],
                            ['key' => 'BUTLE_POWIETRZNE.float.04', 'col' => 6],
                            ['key' => 'BUTLE_POWIETRZNE.float.02', 'col' => 6],
                            ['key' => 'BUTLE_POWIETRZNE.float.01', 'col' => 6],
                            ['widget' => 'line'],
                            ['key' => 'BUTLE_POWIETRZNE.str.04', 'col' => 6],
                            ['key' => 'BUTLE_POWIETRZNE.str.03', 'col' => 6],
                        ],
                    ],
                    [
                        'label' => 'Parametry zaworu',
                        'fields' => [
                            ['key' => 'BUTLE_POWIETRZNE.str.05', 'col' => 6],
                            ['key' => 'BUTLE_POWIETRZNE.str.01', 'col' => 6],
                            ['key' => 'BUTLE_POWIETRZNE.str.02', 'col' => 12],
                        ],
                    ],
                ],
            ],
        ];
    }
}