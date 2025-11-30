<?php 

namespace App\Service\SprzetKategorie;

class ButyKat {

    protected static $k = [
        'id' => 'K_BUTY_STRAZACKIE',
        'nazwa' => 'Buty strażackie',
        'producent' => ['BOSP', 'FHR'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Buty bojowe',
                'typ' => ['Skórzane', 'Gumowe'],
            ],
            [
                'id' => '2', 
                'nazwa' => 'Buty wyjściowe',
            ],
            [
                'id' => '3', 
                'nazwa' => 'Buty koszarowe',
            ],
            [
                'id' => '4', 
                'nazwa' => 'Akcesoria do butów',
            ],
        ]
    ];

    public static function getKategorie(): array {
        return self::$k;
    }
}


