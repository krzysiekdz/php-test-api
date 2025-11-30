<?php
namespace App\Service\SprzetKategorie2;

class SprzetWypOs {}

return [
    'id' => 'ODZIEZ_I_WYPOSAZENIE_OSOBISTE',
    'nazwa' => 'Odzież i Wyposażenie Osobiste',
    'children' => [
        [
            'id' => 'UMUNDUROWANIE',
            'nazwa' => 'Umundurowanie',
            'children' => [
                [
                    'id' => 'UBIOR_KOSZAROWY',
                    'nazwa' => 'Ubiór Koszarowy',
                    'children' => [
                        ['id' => 'KOSZULE_KOSZAROWE', 'nazwa' => 'Koszule'],
                        ['id' => 'SPODNIE_KOSZAROWE', 'nazwa' => 'Spodnie'],
                        ['id' => 'BLUZY_KOSZAROWE', 'nazwa' => 'Bluzy'],
                        ['id' => 'T_SHIRTY_KOSZAROWE', 'nazwa' => 'T-shirty'],
                    ],
                ],
                [
                    'id' => 'UBIOR_WYJSCIOWY_GALOWY',
                    'nazwa' => 'Ubiór Wyjściowy/Galowy',
                    'children' => [
                        ['id' => 'MUNDUR_WYJSCIOWY', 'nazwa' => 'Mundur Wyjściowy'],
                        ['id' => 'KOSZULA_GALOWA', 'nazwa' => 'Koszula Galowa'],
                        ['id' => 'KRAWAT_MUSZKA', 'nazwa' => 'Krawat/Muszka'],
                        ['id' => 'CZAPKA_ROGATYWKA_FURAZERKA', 'nazwa' => 'Czapka Rogatywka/Furażerka'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'ODZIEZ_SPECJALNA',
            'nazwa' => 'Odzież Specjalna',
            'children' => [
                [
                    'id' => 'UBRANIA_SPECJALNE_BOJOWE',
                    'nazwa' => 'Ubrania Specjalne (Bojowe)',
                    'children' => [
                        ['id' => 'UBRANIE_SPECJALNE_NOMEX_PBI', 'nazwa' => 'Ubranie Specjalne Nomex/PBI'],
                        ['id' => 'KOMINIARKI_STRAZACKIE', 'nazwa' => 'Kominiarki Strażackie'],
                    ],
                ],
                [
                    'id' => 'ODZIEZ_NA_WODE_LOD',
                    'nazwa' => 'Odzież na Wodę/Lód',
                    'children' => [
                        ['id' => 'SKAFANDRY_SUCHE_WODNE', 'nazwa' => 'Skafandry Suche'],
                        ['id' => 'PIANKI_NEOPRENOWE', 'nazwa' => 'Pianki Neoprenowe'],
                        ['id' => 'KAMIZELKI_ASEKURACYJNE_RATUNKOWE', 'nazwa' => 'Kamizelki Asekuracyjne/Ratunkowe'],
                    ],
                ],
                [
                    'id' => 'ODZIEZ_CHEMOODPORNA',
                    'nazwa' => 'Odzież Chemoodporna',
                    'children' => [
                        ['id' => 'KOMBINEZONY_GAZOSZCZELNE', 'nazwa' => 'Kombinezony Gazoszczelne'],
                        ['id' => 'KOMBINEZONY_CHEMOODPORNE', 'nazwa' => 'Kombinezony Chemoodporne'],
                    ],
                ],
                [
                    'id' => 'ODZIEZ_LESNA_POLOWA',
                    'nazwa' => 'Odzież Leśna/Polowa',
                    'children' => [
                        ['id' => 'UBRANIA_DO_DZIALAN_LESNYCH', 'nazwa' => 'Ubrania do Działań Leśnych'],
                        ['id' => 'KURTKI_SOFTSHELL_PRZECIWDESZCZOWE', 'nazwa' => 'Kurtki Softshell/Przeciwdeszczowe'],
                    ],
                ],
                [
                    'id' => 'ODZIEZ_DROGOWA',
                    'nazwa' => 'Odzież Drogowa',
                    'children' => [
                        ['id' => 'KAMIZELKI_ODBLASKOWE', 'nazwa' => 'Kamizelki Odblaskowe'],
                        ['id' => 'KURTKI_ODBLASKOWE', 'nazwa' => 'Kurtki Odblaskowe'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'OCHRONA_GLOWY_I_TWARZY',
            'nazwa' => 'Ochrona Głowy i Twarzy',
            'children' => [
                [
                    'id' => 'HELMY',
                    'nazwa' => 'Hełmy',
                    'children' => [
                        ['id' => 'HELMY_STRAZACKIE', 'nazwa' => 'Hełmy Strażackie'],
                        ['id' => 'HELMY_RATOWNICTWO_TECHNICZNE', 'nazwa' => 'Hełmy do Ratownictwa Technicznego'],
                        ['id' => 'HELMY_RATOWNICTWO_WODNE', 'nazwa' => 'Hełmy do Ratownictwa Wodnego'],
                    ],
                ],
                [
                    'id' => 'OCHRONA_TWARZY_WZROKU',
                    'nazwa' => 'Ochrona Twarzy/Wzroku',
                    'children' => [
                        ['id' => 'OKULARY_OCHRONNE', 'nazwa' => 'Okulary Ochronne'],
                        ['id' => 'GOGLE_OCHRONNE', 'nazwa' => 'Gogle Ochronne'],
                        ['id' => 'PRZYLBICE_OCHRONNE', 'nazwa' => 'Przyłbice Ochronne'],
                    ],
                ],
                [
                    'id' => 'OCHRONA_ODDECHOWA',
                    'nazwa' => 'Ochrona Oddechowa',
                    'children' => [
                        ['id' => 'APARATY_OCHRONY_DROG_ODDECHOWYCH', 'nazwa' => 'Aparaty Ochrony Dróg Oddechowych (AODO)'],
                        ['id' => 'MASKI_DO_AODO', 'nazwa' => 'Maski do AODO'],
                        ['id' => 'BUTLE_DO_AODO', 'nazwa' => 'Butle do AODO'],
                        ['id' => 'FILTROPOCHLANIACZE', 'nazwa' => 'Filtropochłaniacze'],
                        ['id' => 'MASKI_UCIECZKOWE', 'nazwa' => 'Maski Ucieczkowe'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'OCHRONA_RAK_I_NOG',
            'nazwa' => 'Ochrona Rąk i Nóg',
            'children' => [
                [
                    'id' => 'REKAWICE',
                    'nazwa' => 'Rękawice',
                    'children' => [
                        ['id' => 'REKAWICE_BOJOWE', 'nazwa' => 'Rękawice Bojowe'],
                        ['id' => 'REKAWICE_TECHNICZNE', 'nazwa' => 'Rękawice Techniczne'],
                        ['id' => 'REKAWICE_MEDYCZNE', 'nazwa' => 'Rękawice Medyczne'],
                        ['id' => 'REKAWICE_CHEMOODPORNE', 'nazwa' => 'Rękawice Chemoodporne'],
                        ['id' => 'REKAWICE_WODOODPORNE', 'nazwa' => 'Rękawice Wodoodporne'],
                    ],
                ],
                [
                    'id' => 'OBUWIE',
                    'nazwa' => 'Obuwie',
                    'children' => [
                        ['id' => 'BUTY_BOJOWE', 'nazwa' => 'Buty Bojowe'],
                        ['id' => 'BUTY_RATOWNICTWO_WODNE', 'nazwa' => 'Buty do Ratownictwa Wodnego'],
                        ['id' => 'KALOSZE', 'nazwa' => 'Kalosze'],
                        ['id' => 'BUTY_ROBOCZE', 'nazwa' => 'Buty Robocze'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'WYPOSAZENIE_INDYWIDUALNE',
            'nazwa' => 'Wyposażenie Indywidualne',
            'children' => [
                [
                    'id' => 'SPRZET_OSOBISTY',
                    'nazwa' => 'Sprzęt Osobisty',
                    'children' => [
                        ['id' => 'PAS_STRAZACKI', 'nazwa' => 'Pas Strażacki'],
                        ['id' => 'LATARKA_KATOWA_INDYWIDUALNA', 'nazwa' => 'Latarka Kątowa (indywidualna)'],
                        ['id' => 'NOZ_RATOWNICZY', 'nazwa' => 'Nóż Ratowniczy'],
                        ['id' => 'RADIOTELEFON_PRZENOSNY_INDYWIDUALNY', 'nazwa' => 'Radiotelefon Przenośny (indywidualny)'],
                        ['id' => 'GWIZDEK_SYGNALIZACYJNY', 'nazwa' => 'Gwizdek Sygnalizacyjny'],
                        ['id' => 'SYGNALIZATOR_BEZRUCHU', 'nazwa' => 'Sygnalizator Bezruchu (PASS Device)'],
                    ],
                ],
                [
                    'id' => 'AKCESORIA_DODATKOWE',
                    'nazwa' => 'Akcesoria Dodatkowe',
                    'children' => [
                        ['id' => 'LADOWNICE_NA_SPRZET', 'nazwa' => 'Ładownice na sprzęt'],
                        ['id' => 'WORKI_NA_SPRZET', 'nazwa' => 'Worki na sprzęt'],
                        ['id' => 'SZELKI_DO_SPODNI', 'nazwa' => 'Szelki'],
                    ],
                ],
            ],
        ],
    ],
];