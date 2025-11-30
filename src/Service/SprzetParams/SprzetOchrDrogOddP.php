<?php

namespace App\Service\SprzetParams;



class SprzetOchrDrogOddP {
    public static function getParams() {
        return [
            'BUTLE_POWIETRZNE' => [
                'str' => [
                    '01' => ['label' => 'Nr zaworu'],
                    '02' => ['label' => 'Nr certyfikatu zaworu'],
                    '03' => ['label' => 'Nr ISO'],
                    '04' => ['label' => 'Data przeglądu UDT'],
                    '05' => ['label' => 'Data produkcji zaworu'],
                ], 
                'int' => [
                    // '01' => ['label' => 'Rok produkcji zaworu', 'suffix' => ''],
                ], 
                'float' => [
                    '01' => ['label' => 'Waga', 'suffix' => 'kg'],
                    '02' => ['label' => 'Temperatura pracy', 'suffix' => "°C"],
                    '03' => ['label' => 'Pojemność butli', 'suffix' => "l."],
                    '04' => ['label' => 'Ciśnienie robocze', 'suffix' => "bar"],
                ], 
                'layout' => [ 
                    [
                        'label' => 'Parametry butli',
                        'fields' => [
                            ['key' => 'float.03', 'col' => 6],
                            ['key' => 'float.04', 'col' => 6],
                            ['key' => 'float.02', 'col' => 6],
                            ['key' => 'float.01', 'col' => 6],
                            ['widget' => 'line'],
                            ['key' => 'str.04', 'col' => 6],
                            ['key' => 'str.03', 'col' => 6],
                        ],
                    ],
                    [
                        'label' => 'Parametry zaworu',
                        'fields' => [
                            ['key' => 'str.05', 'col' => 6],
                            ['key' => 'str.01', 'col' => 6],
                            ['key' => 'str.02', 'col' => 12],
                        ],
                    ],
                ],
            ],
            'NOSZAKI_AODO' => [
                'str' => [
                    '01' => ['label' => 'Data legalizacji'],
                    '02' => ['label' => 'Ważność legalizacji'],
                    '03' => ['label' => 'Data legalizacji aparatu płucnego'],
                    '04' => ['label' => 'Ważność legalizacji aparatu'],
                    '05' => ['label' => 'Nr seryjny aparatu'],

                    '11' => ['label' => 'Model aparatu płucnego'],
                    '12' => ['label' => 'Nr seryjny manometru'],
                    '13' => ['label' => 'Rok produkcji manometru'],
                    '14' => ['label' => 'Nr seryjny reduktora'],
                    '15' => ['label' => 'Rok produkcji reduktora'],
                ], 
                'int' => [
                ], 
                'float' => [
                ], 
                'layout' => [ 
                    [
                        'label' => 'Parametry noszaka',
                        'fields' => [
                            ['key' => 'str.01', 'col' => 6],
                            ['key' => 'str.02', 'col' => 6],
                        ],
                    ],
                    [
                        'label' => 'Aparat płucny',
                        'fields' => [
                            ['key' => 'str.03', 'col' => 6],
                            ['key' => 'str.04', 'col' => 6],
                            ['key' => 'str.05', 'col' => 6],
                            ['key' => 'str.11', 'col' => 6],
                        ],
                    ],
                    [
                        'label' => 'Manometr',
                        'fields' => [
                            ['key' => 'str.12', 'col' => 6],
                            ['key' => 'str.13', 'col' => 6],
                        ],
                    ],
                    [
                        'label' => 'Reduktor ciśnienia',
                        'fields' => [
                            ['key' => 'str.14', 'col' => 6],
                            ['key' => 'str.15', 'col' => 6],
                        ],
                    ],
                ],
            ],
        ];
    }
}