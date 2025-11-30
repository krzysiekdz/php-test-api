<?php

namespace App\Service\SprzetParams;

class SprzetWyposOsobP {
    public static function getParams() {
        return [
            'OBUWIE' => [
                'float' => [
                    '01' => ['label' => 'Rozmiar'],
                    '02' => ['label' => 'Długość wkładki', 'suffix' => '(cm)'],
                ], 
                'layout' => [
                    [
                        'label' => 'Parametry obuwia',
                        'fields' => [
                            ['key' => 'float.01', 'col' => 6],
                            ['key' => 'float.02', 'col' => 6],
                        ],
                    ],
                ],
            ],

            'BUTY_BOJOWE' => [
                'float' => [
                    '01' => ['label' => 'Wysokość cholewki', 'suffix' => '(cm)'],
                ], 
                'layout' => [
                    [
                        'label' => 'Parametry obuwia bojowego',
                        'fields' => [
                            ['key' => 'float.01', 'col' => 6],
                            ['key' => 'OBUWIE.float.01', 'col' => 6],
                            ['key' => 'OBUWIE.float.02', 'col' => 6],
                        ],
                    ],
                ],
            ],
        ];
    }
}

