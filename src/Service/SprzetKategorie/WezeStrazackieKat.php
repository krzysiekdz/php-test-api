<?php 

namespace App\Service\SprzetKategorie;

class WezeStrazackieKat {

    protected static $k = [
        'id' => 'K_WEZE_STRAZACKIE',
        'nazwa' => 'Węże strażackie',
        'producent' => ['Bezalin', 'Gamrat', 'GIL', 'HV Grunwald', 'Kadimex', 'Mały strażak', 'MikoRescueTech', 'OSW Eschlbach'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Wąż pożarniczy tłoczny',
                'typ' => ['W25', 'W38', 'W42', 'W52', 'W75', 'W110',],
                'podtyp' => ['20-ŁA', '30-ŁA'],
            ],
            [
                'id' => '2', 
                'nazwa' => 'Wąż ssawny',
                'typ' => ['W25', 'W38', 'W42', 'W52', 'W75', 'W110',],
                'podtyp' => ['1600-ŁA', '2500-ŁA'],
            ],
            [
                'id' => '3', 
                'nazwa' => 'Noszak do węży',
            ],
            [
                'id' => '4', 
                'nazwa' => 'Mostek przejazdowy',
            ],
            [
                'id' => '5', 
                'nazwa' => 'Zwijadło do węży',
            ],
            [
                'id' => '6', 
                'nazwa' => 'Akcesoria do węży',
                'typ' => ['Siodełko wężowe', 'Trzymak do mocowania łączników', 'Drut do taśmowania', 'Hak do węży', 'Maszynka do taśmowania węży', 'Myjka do węży'],
            ],
        ]
    ];
    
    public static function getKategorie(): array {
        return self::$k;
    }
}

