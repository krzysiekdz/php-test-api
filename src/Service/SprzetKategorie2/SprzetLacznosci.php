<?php
namespace App\Service\SprzetKategorie2;

class SprzetLacznosci {}

return [
    'id' => 'SPRZET_LACZNOSCI_I_NAWIGACJI',
    'nazwa' => 'Sprzęt Łączności i Nawigacji',
    'children' => [
        [
            'id' => 'RADIOTELEFONY',
            'nazwa' => 'Radiotelefony',
            'children' => [

                ['id' => 'RT_PRZENOSNE_CYFROWE', 'nazwa' => 'Radiotelefon Przenośny Cyfrowy'],
                ['id' => 'RT_PRZENOSNE_ANALOGOWE', 'nazwa' => 'Radiotelefon Przenośny Analogowy'],
                ['id' => 'RT_SAMOCHODOWY_ANALOGOWY', 'nazwa' => 'Radiotelefon Samochodowy Analogowy'],
                ['id' => 'RT_SAMOCHODOWY_CYFROWY', 'nazwa' => 'Radiotelefon Samochodowy Cyfrowy'],
                ['id' => 'RT_STACJONARNY', 'nazwa' => 'Radiotelefon Stacjonarny'],
                ['id' => 'ANTENA_STACJONARNA', 'nazwa' => 'Antena Stacjonarna'],
                ['id' => 'TERMINAL_DSP', 'nazwa' => 'Terminal DSP'],
                [
                    'id' => 'AKCESORIA_RADIOWE',
                    'nazwa' => 'Akcesoria Radiowe',
                    'children' => [
                        ['id' => 'AKC_BATERIA', 'nazwa' => 'Bateria'],
                        ['id' => 'AKC_LADOWARKA', 'nazwa' => 'Ładowarka'],
                        ['id' => 'AKC_ANTENY', 'nazwa' => 'Antena'],
                        ['id' => 'AKC_MIKROFONOGLOSNIKI', 'nazwa' => 'Mikrofonogłośnik (gruszka)'],
                        ['id' => 'AKC_ZESTAWY_SLUCHAWKOWE', 'nazwa' => 'Zestaw podchełmowy'],
                        ['id' => 'AKC_ZESTAWY_SLUCHAWKOWE', 'nazwa' => 'Zestaw słuchawkowy'],
                        ['id' => 'AKC_FUTERLAY_UCHWYTY', 'nazwa' => 'Futerał'],
                        ['id' => 'AKC_FUTERLAY_UCHWYTY', 'nazwa' => 'Uchwyt'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'LACZNOSC_ALTERNATYWNA',
            'nazwa' => 'Łączność Alternatywna',
            'children' => [
                [
                    'id' => 'TELEFONY',
                    'nazwa' => 'Telefony',
                    'children' => [
                        ['id' => 'TEL_KOMORKOWE', 'nazwa' => 'Komórkowe'],
                        ['id' => 'TEL_SATELITARNE', 'nazwa' => 'Satelitarne'],
                    ],
                ],
                [
                    'id' => 'TRANSMISJA_DANYCH',
                    'nazwa' => 'Transmisja Danych',
                    'children' => [
                        ['id' => 'MODEMY_GSMLTE', 'nazwa' => 'Modemy GSM/LTE'],
                        ['id' => 'ROUTERY_WIFI', 'nazwa' => 'Routery WiFi'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'NAWIGACJA_I_POZYCJONOWANIE',
            'nazwa' => 'Nawigacja i Pozycjonowanie',
            'children' => [
                [
                    'id' => 'SYSTEMY_GPS',
                    'nazwa' => 'Systemy GPS',
                    'children' => [
                        ['id' => 'GPS_SAMOCHODOWE', 'nazwa' => 'Nawigacje Samochodowe'],
                        ['id' => 'GPS_RECZNE', 'nazwa' => 'Nawigacje Ręczne'],
                        ['id' => 'GPS_TABLETY_SMARTFONY', 'nazwa' => 'Tablety/Smartfony'],
                    ],
                ],
                [
                    'id' => 'MATERIALY_KARTOGRAFICZNE',
                    'nazwa' => 'Materiały Kartograficzne',
                    'children' => [
                        ['id' => 'MAPY_TOPOGRAFICZNE', 'nazwa' => 'Mapy Topograficzne'],
                        ['id' => 'MAPY_OPERACYJNE', 'nazwa' => 'Mapy Operacyjne'],
                        ['id' => 'PLANY_OBIEKTOW', 'nazwa' => 'Plany Obiektów'],
                    ],
                ],
                [
                    'id' => 'KOMPASY',
                    'nazwa' => 'Kompasy',
                    'children' => [
                        ['id' => 'KOMPASY_MAGNETYCZNE', 'nazwa' => 'Kompasy Magnetyczne'],
                        ['id' => 'BUSOLE', 'nazwa' => 'Busole'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'SYGNALIZACJA',
            'nazwa' => 'Sygnalizacja',
            'children' => [
                [
                    'id' => 'SYGNALIZATORY_OSOBISTE',
                    'nazwa' => 'Sygnalizatory Osobiste',
                    'children' => [
                        ['id' => 'SYGN_BEZRUCHU', 'nazwa' => 'Sygnalizator Bezruchu'],
                        ['id' => 'SYGN_GWIZDKI', 'nazwa' => 'Gwizdek Ratowniczy'],
                        ['id' => 'SYGN_FLARY', 'nazwa' => 'Flara Sygnalizacyjna'],
                    ],
                ],
                [
                    'id' => 'SYGNALIZACJA_WIZUALNA',
                    'nazwa' => 'Sygnalizacja Wizualna',
                    'children' => [
                        ['id' => 'SYGN_WIZ_LATARKI', 'nazwa' => 'Latarka Sygnalizacyjna'],
                        ['id' => 'SYGN_WIZ_SWIETLNE', 'nazwa' => 'Sygnalizator Świetlny'],
                        ['id' => 'SYGN_WIZ_CHORAGIEWKI', 'nazwa' => 'Chorągiewka Sygnalizacyjna'],
                    ],
                ],
                [
                    'id' => 'SYGNALIZACJA_DZWIEKOWA',
                    'nazwa' => 'Sygnalizacja Dźwiękowa',
                    'children' => [
                        ['id' => 'SYGN_DZW_MEGAFONY', 'nazwa' => 'Megafony'],
                        ['id' => 'SYGN_DZW_SYRENY_RECZNE', 'nazwa' => 'Syreny Ręczne'],
                        ['id' => 'SYGN_DZW_SYRENY_ELEKTRYCZNE', 'nazwa' => 'Syreny Elektryczne'],
                        ['id' => 'SYGN_DZW_SYRENY_OSTRZEGAWCZE', 'nazwa' => 'Syreny do ostrzegania'],
                    ],
                ],
            ],
        ],
    ],
];