<?php 

namespace App\Service\SprzetKategorie;

class MotopompyKat {

    protected static $k = [
        'id' => 'K_MOTOPOMPY_SP',
        'nazwa' => 'Motopompy spalinowe',
        'producent' => ['Honda', 'KOSHIN', 'PH Pavlis Hartman', 'STIHL'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Motopompa do chemikaliów',
            ],
            [
                'id' => '2', 
                'nazwa' => 'Motopompa do wody czystej',
            ],
            [
                'id' => '3', 
                'nazwa' => 'Motopompa półszlamowa',
            ],
            [
                'id' => '4', 
                'nazwa' => 'Motopompa szlamowa',
            ],
            [
                'id' => '5', 
                'nazwa' => 'Motopompa wysokociśnieniowa',
            ],
            [
                'id' => '6', 
                'nazwa' => 'Motopompa pływająca',
            ],
            [
                'id' => '7', 
                'nazwa' => 'Motopompa pożarnicza',
            ],
        ]
    ];

    public static function getKategorie(): array {
        return self::$k;
    }
}


