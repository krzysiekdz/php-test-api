<?php

namespace App\Service\SprzetParams;

class SprzetOswietlP {
    public static function getParams() {
        return [
            // 'ZAS_AGREGATY' => 'SPRZET_SILNIKOWY', //mozliwosc wskazania innych parametrow z jakich korzystamy - po prostu skopiowanie tablicy
            'ZAS_AGREGATY' => [
                // 'extends' => ['SPRZET_SILNIKOWY'], //tutaj tez skopiuja sie tabele
                'str' => [
                    '01' => ['label' => 'Rodzaj paliwa', 'values'=>['PB 95', 'PB 98', 'ON', 'LPG', 'CNG', 'HVO', 'Biodiesel']],
                    '02' => ['label' => 'Rodzaj oleju', 'values'=>['SAE 5W-30', 'SAE 10W-30', 'SAE 10W-40', 'SAE 15W-40', 'SAE 20W-50']],
                    '03' => ['label' => 'Numer seryjny silnika'],
                    '04' => ['label' => 'Typ silnika'],
                    '05' => ['label' => 'Nr seryjny prądnicy'],

                    '11' => ['label' => 'Typ rozruchu'],
                    '12' => ['label' => 'Stabilizator napięcia'],
                ], 
                'int' => [
                ], 
                'float' => [
                    '01' => ['label' => 'Pojemność zbiornika paliwa', 'suffix' => 'l'],
                    '02' => ['label' => 'Zużycie paliwa', 'suffix' => 'l/h'],
                    '03' => ['label' => 'Zużycie paliwa przy rozruchu', 'suffix' => 'l'],
                    '04' => ['label' => 'Pojemność oleju silnikowego', 'suffix' => 'l'],
                    '05' => ['label' => 'Zużycie oleju', 'suffix' => 'l/h'],
                    
                    '11' => ['label' => 'Napięcie znamionowe', 'suffix' => 'V'],
                    '12' => ['label' => 'Prąd znamionowy', 'suffix' => 'A'],
                    '13' => ['label' => 'Moc znamionowa', 'suffix' => 'kW'],
                    '14' => ['label' => 'Waga', 'suffix' => 'kg'],
                    
                ], 
                'layout' => [ //mozna tez rodzielic widoki na: form oraz preview, ale chyba nie bedzie to potrzebne; layout sie nie dziedziczy - zawsze brany osatni - najglebszy, bo moze on miec dostep do wyzszych w hierarchii
                    [
                        'label' => 'Parametry silnika',
                        // 'addAsFirst' => [], //jesli chcemy dziedziczyc layout i tylko dodac cos na poczaktu lub koncu  
                        // 'addAsLast' => [], 
                        'fields' => [
                            ['key' => 'str.04'], // [key => 'SPRZET_SILNIKOWY.str.01'] - odwolanie do innego zestawu parametrow, tutaj domyslnie odwojmey sie do tego zestawu
                            ['key' => 'str.03'],
                            ['key' => 'str.02', 'col' => 6],
                            ['key' => 'str.01', 'col' => 6],
                            ['key' => 'str.11', 'col' => 6],
                            ['key' => 'str.12', 'col' => 6],
                            ['widget' => 'line'],
                            ['key' => 'float.01', 'col' => 6],
                            ['key' => 'float.04', 'col' => 6],
                            ['key' => 'float.02', 'col' => 6],
                            ['key' => 'float.03', 'col' => 6],
                            ['key' => 'float.05', 'col' => 6],
                            ['widget' => 'space', 'col' => 6],
                        ],
                    ],
                    [
                        'label' => 'Parametry elektryczne',
                        'fields' => [
                            ['key' => 'float.11', 'col' => 6],
                            ['key' => 'float.12', 'col' => 6],
                            ['key' => 'float.13', 'col' => 6],
                            ['widget' => 'space', 'col' => 6],
                            ['widget' => 'line'],
                            ['key' => 'str.05', 'col' => 12],
                            ['key' => 'str.12', 'col' => 6],
                            ['widget' => 'space', 'col' => 6],
                        ],
                    ],
                    [
                        'label' => 'Parametry ogólne',
                        'fields' => [
                            ['key' => 'float.14', 'col' => 6], 
                            ['key' => 'str.11', 'col' => 6], 
                        ],
                    ],
                ],
            ],
        ];
    }
}