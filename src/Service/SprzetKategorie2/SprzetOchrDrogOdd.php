<?php
namespace App\Service\SprzetKategorie2;

class SprzetOchrDrogOdd {}

return [
    'id' => 'SPRZET_OCHRONY_DROG_ODDECHOWYCH',
    'nazwa' => 'Sprzęt Ochrony Dróg Oddechowych',
    'children' => [
        [
            'id' => 'APARATY_OCHRONY_DROG_ODDECHOWYCH',
            'nazwa' => 'Aparaty Ochrony Dróg Oddechowych (ODO)',
            'children' => [
                [
                    'id' => 'APARATY_NADCISNIENIOWE',
                    'nazwa' => 'Aparaty Nadciśnieniowe',
                    // 'children' => [
                    //     ['id' => 'AODO_OTWARTY_OBIEG', 'nazwa' => 'Z Otwartym Obiegiem'],
                    //     ['id' => 'AODO_ZAMKNIETY_OBIEG', 'nazwa' => 'Z Zamkniętym Obiegiem'],
                    // ],
                ],
                [
                    'id' => 'ZESTAWY_UCIECZKOWE',
                    'nazwa' => 'Zestawy Ucieczkowe',
                    'children' => [
                        ['id' => 'APARATY_UCIECZKOWE', 'nazwa' => 'Aparaty Ucieczkowe'],
                        ['id' => 'KAPTURY_UCIECZKOWE', 'nazwa' => 'Kaptury Ucieczkowe'],
                    ],
                ],
                [
                    'id' => 'AKCESORIA_DO_AODO',
                    'nazwa' => 'Pozostałe akcesoria do ODO',
                    'children' => [
                        ['id' => 'NOSZAKI_AODO', 'nazwa' => 'Noszaki'],
                        ['id' => 'REDUKTORY_CISNIENIA', 'nazwa' => 'Reduktory Ciśnienia'],
                        ['id' => 'AUTOMATY_ODDECHOWE', 'nazwa' => 'Automaty Oddechowe'],
                        ['id' => 'MANOMETRY_AODO', 'nazwa' => 'Manometry'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'BUTLE_I_KOMPRESORY',
            'nazwa' => 'Butle i Kompresory',
            'children' => [
                [
                    'id' => 'BUTLE_POWIETRZNE',
                    'nazwa' => 'Butle Powietrzne',
                    'children' => [
                        ['id' => 'BUTLE_KOMPOZYTOWE', 'nazwa' => 'Butle Kompozytowe'],
                        ['id' => 'BUTLE_STALOWE', 'nazwa' => 'Butle Stalowe'],
                    ],
                ],
                [
                    'id' => 'KOMPRESORY_DO_NAPELNIANIA_BUTLI',
                    'nazwa' => 'Kompresory do Napełniania Butli',
                    'children' => [
                        ['id' => 'KOMPRESORY_STACJONARNE', 'nazwa' => 'Kompresory Stacjonarne'],
                        ['id' => 'KOMPRESORY_PRZENOSNE', 'nazwa' => 'Kompresory Przenośne'],
                    ],
                ],
                [
                    'id' => 'AKCESORIA_DO_BUTLI',
                    'nazwa' => '⠀Akcesoria do Butli',
                    'children' => [
                        ['id' => 'ZAWORY_BUTLOWE', 'nazwa' => 'Zawory do butli'],
                        ['id' => 'ADAPTERY_DO_NAPELNIANIA', 'nazwa' => 'Adaptery do Napełniania'],
                        ['id' => 'POKROWCE_NA_BUTLE', 'nazwa' => 'Pokrowce na Butle'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'MASKI_I_FILTROPOCHLANIACZE',
            'nazwa' => 'Maski i Filtropochłaniacze',
            'children' => [
                [
                    'id' => 'MASKI_PELNOTWARZOWE',
                    'nazwa' => 'Maski Pełnotwarzowe',
                    'children' => [
                        ['id' => 'MASKI_DO_AODO', 'nazwa' => 'Maski do ODO'],
                        ['id' => 'MASKI_DO_FILTROPOCHLANIACZY', 'nazwa' => '⠀Maski do Filtropochłaniaczy'],
                    ],
                ],
                [
                    'id' => 'POLMASKI',
                    'nazwa' => 'Półmaski',
                    'children' => [
                        ['id' => 'POLMASKI_WIELOKROTNE', 'nazwa' => 'Wielokrotnego Użytku'],
                        ['id' => 'POLMASKI_JEDNORAZOWE', 'nazwa' => 'Jednorazowe'],
                    ],
                ],
                [
                    'id' => 'FILTROPOCHLANIACZE',
                    'nazwa' => 'Filtropochłaniacze',
                    'children' => [
                        ['id' => 'FILTRY_CZASTEK_STALYCH', 'nazwa' => 'Filtry Cząstek Stałych'],
                        ['id' => 'POCHLANIACZE_GAZOWE', 'nazwa' => 'Pochłaniacze Gazowe'],
                        ['id' => 'FILTROPOCHLANIACZE_KOMBINOWANE', 'nazwa' => 'Filtry do kombinezonu'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'TESTERY_SPRZETU_ODO',
            'nazwa' => 'Testery Sprzętu ODO',
            'children' => [
                ['id' => 'TESTERY_MASEK', 'nazwa' => 'Do Testowania Masek'],
                ['id' => 'TESTERY_AODO', 'nazwa' => 'Do Testowania ODO'],
            ],
        ],
        // [
        //     'id' => 'SPRZET_KONTROLNO_POMIAROWY',
        //     'nazwa' => 'Sprzęt Kontrolno-Pomiarowy',
        //     'children' => [
        //         [
        //             'id' => 'DETEKTORY_GAZOW',
        //             'nazwa' => 'Detektory Gazów',
        //             'children' => [
        //                 ['id' => 'DETEKTORY_WIELOGAZOWE', 'nazwa' => 'Wielogazowe'],
        //                 ['id' => 'DETEKTORY_JEDNOGAZOWE', 'nazwa' => 'Jednogazowe'],
        //             ],
        //         ],
        //         [
        //             'id' => 'URZADZENIA_DO_OCENY_JAKOSCI_POWIETRZA',
        //             'nazwa' => 'Do Oceny Jakości Powietrza',
        //             'children' => [
        //                 ['id' => 'ANALIZATORY_POWIETRZA', 'nazwa' => 'Analizatory Powietrza'],
        //             ],
        //         ],
        //     ],
        // ],
        [
            'id' => 'AKCESORIA_DODATKOWE_ODO',
            'nazwa' => '⠀Akcesoria Dodatkowe  ODO',
            'children' => [
                // [
                //     'id' => 'ZESTAWY_RATOWNICZE_ODO',
                //     'nazwa' => 'Zestawy Ratownicze ODO',
                //     'children' => [
                //         ['id' => 'ZESTAW_RATOWNICZY_RIT', 'nazwa' => 'Zestaw Ratowniczy (RIT Pack)'],
                //         ['id' => 'WEZE_DOLADOWUJACE', 'nazwa' => 'Węże Doładowujące'],
                //     ],
                // ],
                // [
                //     'id' => 'KAMIZELKI_PASZE_NA_AODO',
                //     'nazwa' => 'Kamizelki/Pasze na ODO',
                //     'children' => [
                //         ['id' => 'KAMIZELKI_TRANSPORTOWE', 'nazwa' => 'Kamizelki Transportowe'],
                //     ],
                // ],
                [
                    'id' => 'WORKI_NA_MASKI_I_FILTRY',
                    'nazwa' => 'Worki / pokrowce na maski',
                    // 'children' => [
                    //     ['id' => 'WORKI_TRANSPORTOWE_MASEK', 'nazwa' => 'Worki do Transportu Masek'],
                    //     ['id' => 'POJEMNIKI_NA_ZUZYTE_FILTRY', 'nazwa' => 'Pojemniki na Zużyte Filtry'],
                    // ],
                ],
                [
                    'id' => 'WORKI_NA_MASKI_I_FILTRY2',
                    'nazwa' => 'Pojemniki plastikowe na maski',
                ],
            ],
        ],
    ],
];