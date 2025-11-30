<?php
namespace App\Service\SprzetKategorie2;

class WyposazenieRemizy {}

return [
    'id' => 'WYPOSAZENIE_REMIZY',
    'nazwa' => 'Wyposażenie Remizy',
    'children' => [
        [
            'id'=> 'SYSTEMY_ALARMOWE_I_OSTRZEGAWCZE',
            'nazwa' => 'Systemy Alarmowe i Ostrzegawcze',
            'children' => [
                ['id'=> 'SYRENA_STRAZACKA', 'nazwa' => 'Syrena Strażacka'],
                ['id'=> 'SYRENA_OC', 'nazwa' => 'Syrena Alarmowania do Obrony Cywilnej'],
                ['id'=> 'ANTENA_DSP', 'nazwa' => 'Antena DSP'],
                ['id'=> 'ALARM', 'nazwa' => 'Alarm'],
            ],
        ],
        [
            'id' => 'MEBLE_I_WYPOSAZENIE_SOCJALNE',
            'nazwa' => 'Meble i Wyposażenie Socjalne',
            'children' => [
                [
                    'id' => 'MEBLE_OGOLNE',
                    'nazwa' => 'Meble',
                    'children' => [
                        ['id' => 'STOLY', 'nazwa' => 'Stół'],
                        ['id' => 'KRZESLA', 'nazwa' => 'Krzesło'],
                        ['id' => 'SZAFY', 'nazwa' => 'Szafa'],
                        ['id' => 'LOZKA_KANAPY', 'nazwa' => 'Łóżko/Kanapa'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'SPRZET_BIUROWY_I_KOMPUTEROWY',
            'nazwa' => 'Sprzęt Biurowy i Komputerowy',
            'children' => [
                [
                    'id' => 'MEBLE_BIUROWE',
                    'nazwa' => 'Meble Biurowe',
                    'children' => [
                        ['id' => 'BIURKA', 'nazwa' => 'Biurko'],
                        ['id' => 'KRZESLA_BIUROWE', 'nazwa' => 'Krzesło Biurowe'],
                        ['id' => 'REGALY_NA_DOKUMENTY', 'nazwa' => 'Regał na Dokumenty'],
                        ['id' => 'KOSZ_NA_SMIECI', 'nazwa' => 'Kosz na Śmieci'],
                        ['id' => 'WIESZAK_NA_UBRANIA', 'nazwa' => 'Wieszak na Ubrania'],
                        ['id' => 'TABLICA_INFORMACYJNA', 'nazwa' => 'Tablica Informacyjna'],
                        ['id' => 'GABLOTA_NA_PUCHARY', 'nazwa' => 'Gablota na Puchary'],
                        ['id' => 'GABLOTA_NA_SZTANDAR_OSP', 'nazwa' => 'Gablota na Sztandar OSP'],
                    ],
                ],
                [
                    'id' => 'SPRZET_KOMPUTEROWY',
                    'nazwa' => 'Sprzęt Komputerowy',
                    'children' => [
                        ['id' => 'KOMPUTERY_STACJONARNE', 'nazwa' => 'Komputer Stacjonarny'],
                        ['id' => 'LAPTOPY', 'nazwa' => 'Laptop'],
                        ['id' => 'DRUKARKI', 'nazwa' => 'Drukarka'],
                        ['id' => 'SKANERY', 'nazwa' => 'Skaner'],
                        ['id' => 'MONITORY', 'nazwa' => 'Monitor'],
                    ],
                ],
                [
                    'id' => 'SPRZET_LACZNOSCI_BIUROWEJ',
                    'nazwa' => 'Sprzęt Łączności',
                    'children' => [
                        ['id' => 'MODEMY_GSM', 'nazwa' => 'Modem GSM'],
                        ['id' => 'TERMINAL_DSP', 'nazwa' => 'Terminal DSP'],
                        ['id' => 'RADIOTELEFONY_BAZOWE_BIUROWE', 'nazwa' => 'Radiotelefon Bazowy'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'NARZEDZIA_I_WYPOSAZENIE_WARSZTATOWE',
            'nazwa' => 'Narzędzia i Wyposażenie Warsztatowe',
            'children' => [
                [
                    'id' => 'NARZEDZIA_RECZNE_WARSZTAT',
                    'nazwa' => 'Narzędzia Ręczne',
                    'children' => [
                        ['id' => 'ZESTAWY_KLUCZY', 'nazwa' => 'Zestaw Kluczy'],
                        ['id' => 'ZESTAWY_WKRETAKOW', 'nazwa' => 'Zestaw Wkrętaków'],
                        ['id' => 'MLOTKI', 'nazwa' => 'Młotek'],
                        ['id' => 'PILY_WARSZTAT', 'nazwa' => 'Piła'],
                        ['id' => 'PILNIKI', 'nazwa' => 'Pilnik'],
                        ['id' => 'IMADLA', 'nazwa' => 'Imadło'],
                    ],
                ],
                [
                    'id' => 'ELEKTRONARZEDZIA_WARSZTAT',
                    'nazwa' => 'Elektronarzędzia',
                    'children' => [
                        ['id' => 'WIERTARKI_WARSZTAT', 'nazwa' => 'Wiertarka'],
                        ['id' => 'SZLIFIERKI', 'nazwa' => 'Szlifierka'],
                        ['id' => 'SPAWARKI', 'nazwa' => 'Spawarka'],
                        ['id' => 'KOMPRESOR_WARSZTAT', 'nazwa' => 'Kompresor'],
                    ],
                ],
                [
                    'id' => 'SPRZET_DO_KONSERWACJI_POJAZDOW',
                    'nazwa' => 'Sprzęt do Konserwacji Pojazdów',
                    'children' => [
                        ['id' => 'PODNOSNIKI_SAMOCHODOWE', 'nazwa' => 'Podnośnik Samochodowy'],
                        ['id' => 'MYJKI_CISNIENIOWE', 'nazwa' => 'Myjka Ciśnieniowa'],
                        ['id' => 'PROSTOWNIKI_DO_AKUMULATOROW', 'nazwa' => 'Prostownik do Akumulatorów'],
                    ],
                ],
            ],
        ],
        // [
        //     'id' => 'SPRZET_DO_MAGAZYNOWANIA_I_PRZECHOWYWANIA',
        //     'nazwa' => 'Sprzęt do Magazynowania i Przechowywania',
        //     'children' => [
        //         [
        //             'id' => 'REGALY_MAGAZYNOWE',
        //             'nazwa' => 'Regały Magazynowe',
        //             'children' => [
        //                 ['id' => 'REGALY_METALOWE', 'nazwa' => 'Regały Metalowe'],
        //                 ['id' => 'POLKI', 'nazwa' => 'Półki'],
        //             ],
        //         ],
        //         [
        //             'id' => 'SZAFY_MAGAZYNOWE',
        //             'nazwa' => 'Szafy',
        //             'children' => [
        //                 ['id' => 'SZAFY_NA_ODZIEZ', 'nazwa' => 'Szafy na Odzież'],
        //                 ['id' => 'SZAFY_NA_SPRZET', 'nazwa' => 'Szafy na Sprzęt'],
        //             ],
        //         ],
        //         [
        //             'id' => 'SKRZYNIE_MAGAZYNOWE',
        //             'nazwa' => 'Skrzynie',
        //             'children' => [
        //                 ['id' => 'SKRZYNIE_NA_NARZEDZIA', 'nazwa' => 'Skrzynie na Narzędzia'],
        //                 ['id' => 'SKRZYNIE_TRANSPORTOWE_MAGAZYN', 'nazwa' => 'Skrzynie Transportowe'],
        //             ],
        //         ],
        //     ],
        // ],
        // [
        //     'id' => 'SPRZET_DO_CZYSZCZENIA_I_KONSERWACJI',
        //     'nazwa' => 'Sprzęt do Czyszczenia i Konserwacji',
        //     'children' => [
        //         [
        //             'id' => 'SPRZET_DO_SPRZATANIA',
        //             'nazwa' => 'Sprzęt do Sprzątania',
        //             'children' => [
        //                 ['id' => 'ODKURZACZE', 'nazwa' => 'Odkurzacze'],
        //                 ['id' => 'MOPY', 'nazwa' => 'Mopy'],
        //                 ['id' => 'ZMIOTKI', 'nazwa' => 'Zmiotki'],
        //                 ['id' => 'SRODKI_CZYSTOSCI', 'nazwa' => 'Środki Czystości'],
        //             ],
        //         ],
        //         [
        //             'id' => 'SPRZET_DO_KONSERWACJI_SPRZETU',
        //             'nazwa' => 'Sprzęt do Konserwacji Sprzętu',
        //             'children' => [
        //                 ['id' => 'SMARY', 'nazwa' => 'Smary'],
        //                 ['id' => 'OLEJE', 'nazwa' => 'Oleje'],
        //                 ['id' => 'SRODKI_DO_CZYSZCZENIA_SPRZETU', 'nazwa' => 'Środki do Czyszczenia Sprzętu'],
        //             ],
        //         ],
        //     ],
        // ],
    ],
];