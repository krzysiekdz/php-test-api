<?php
namespace App\Service\SprzetKategorie2;

//gemini

class SprzetGasniczy2 {}

return [
    'id' => 'SPRZET_GASNICZY',
    'nazwa' => 'Sprzęt Gaśniczy',
    'children' => [
        [
            'id' => 'WEZE_POZARNICZE_I_LACZNIKI',
            'nazwa' => 'Węże Pożarnicze i Łączniki',
            'children' => [
                [
                    'id' => 'WEZE_TLOCZNE',
                    'nazwa' => 'Węże Tłoczne',
                    'children' => [
                        ['id' => 'WEZE_W25', 'nazwa' => 'Węże W-25'],
                        ['id' => 'WEZE_W52', 'nazwa' => 'Węże W-52'],
                        ['id' => 'WEZE_W75', 'nazwa' => 'Węże W-75'],
                        ['id' => 'WEZE_W110', 'nazwa' => 'Węże W-110'],
                        ['id' => 'WEZE_WYSOKOCISNIENIOWE', 'nazwa' => 'Węże wysokociśnieniowe'],
                    ],
                ],
                [
                    'id' => 'WEZE_SSACE',
                    'nazwa' => 'Węże Ssące',
                    'children' => [
                        ['id' => 'WEZE_SSAWNE_SZTYWNE', 'nazwa' => 'Węże ssawne sztywne'],
                        ['id' => 'WEZE_SSAWNE_POLSZTYWNE', 'nazwa' => 'Węże ssawne półsztywne'],
                    ],
                ],
                [
                    'id' => 'LACZNIKI_I_PRZEJSCIOWKI',
                    'nazwa' => 'Łączniki i Przejściówki',
                    'children' => [
                        ['id' => 'LACZNIKI_NA_WEZE', 'nazwa' => 'Łączniki na węże'],
                        ['id' => 'PRZEJSCIOWKI_REDUKCYJNE', 'nazwa' => 'Przejściówki redukcyjne'],
                        ['id' => 'PRZEJSCIOWKI_PRZEJSCIOWE', 'nazwa' => 'Przejściówki przejściowe'],
                        ['id' => 'ZASLEPKI_DO_LACZNIKOW', 'nazwa' => 'Zaślepki do łączników'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'ARMATURA_WODNA_I_PIANOWA',
            'nazwa' => 'Armatura Wodna i Pianowa',
            'children' => [
                [
                    'id' => 'PRADOWNICE',
                    'nazwa' => 'Prądownice',
                    'children' => [
                        [
                            'id' => 'PRADOWNICE_WODNE',
                            'nazwa' => 'Prądownice Wodne',
                            'children' => [
                                ['id' => 'PRADOWNICE_PROSTE_JEDNOSTRUMIENIOWE', 'nazwa' => 'Prądownice proste/jednostrumieniowe'],
                                ['id' => 'PRADOWNICE_UNIWERSALNE_REGULOWANE', 'nazwa' => 'Prądownice uniwersalne/regulowane'],
                                ['id' => 'PRADOWNICE_PISTOLETOWE', 'nazwa' => 'Prądownice pistoletowe'],
                                ['id' => 'PRADOWNICE_WYSOKOCISNIENIOWE', 'nazwa' => 'Prądownice wysokociśnieniowe'],
                            ],
                        ],
                        [
                            'id' => 'PRADOWNICE_PIANOWE',
                            'nazwa' => 'Prądownice Pianowe',
                            'children' => [
                                ['id' => 'PRADOWNICE_PIANY_LEKKIEJ', 'nazwa' => 'Prądownice do piany lekkiej'],
                                ['id' => 'PRADOWNICE_PIANY_SREDNIEJ', 'nazwa' => 'Prądownice do piany średniej'],
                                ['id' => 'PRADOWNICE_PIANY_CIEZKIEJ', 'nazwa' => 'Prądownice do piany ciężkiej'],
                            ],
                        ],
                    ],
                ],
                ['id' => 'ROZDZIELACZE_I_ZBIERACZE', 'nazwa' => 'Rozdzielacze i Zbieracze'],
                [
                    'id' => 'ARMATURA_ZASILAJACA_SSACA',
                    'nazwa' => 'Armatura Zasilająca/Ssąca',
                    'children' => [
                        ['id' => 'SMOKI_SSAWNE_I_KOSZE', 'nazwa' => 'Smoki ssawne i kosze'],
                        ['id' => 'HYDRANTY', 'nazwa' => 'Hydranty'],
                        ['id' => 'STOJAKI_HYDRANTOWE', 'nazwa' => 'Stojaki hydrantowe'],
                        ['id' => 'KLUCZE_DO_HYDRANTOW', 'nazwa' => 'Klucze do hydrantów'],
                        ['id' => 'PRZEJSCIOWKI_HYDRANTOWE', 'nazwa' => 'Przejściówki hydrantowe'],
                    ],
                ],
                [
                    'id' => 'POZOSTALA_ARMATURA_STERUJACA',
                    'nazwa' => 'Pozostała Armatura Sterująca',
                    'children' => [
                        ['id' => 'PRZELACZNIKI_CISNIENIOWE', 'nazwa' => 'Przełączniki ciśnieniowe'],
                        ['id' => 'ZASUWKI_LINIOWE_ZAWORY', 'nazwa' => 'Zasuwki liniowe/zawory'],
                        ['id' => 'MOSTKI_PRZEJAZDOWE', 'nazwa' => 'Mostki przejazdowe'],
                        ['id' => 'WYTWORNICE_PIANY_PNEUMATYCZNE', 'nazwa' => 'Wytwornice piany pneumatyczne'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'PODRECZNY_SPRZET_GASNICZY',
            'nazwa' => 'Podręczny Sprzęt Gaśniczy',
            'children' => [
                [
                    'id' => 'GASNICE_PRZENOSNE',
                    'nazwa' => 'Gaśnice Przenośne',
                    'children' => [
                        ['id' => 'GASNICE_PROSZKOWE', 'nazwa' => 'Gaśnice proszkowe'],
                        ['id' => 'GASNICE_SNIEGOWE_CO2', 'nazwa' => 'Gaśnice śniegowe (CO2)'],
                        ['id' => 'GASNICE_PIANOWE', 'nazwa' => 'Gaśnice pianowe'],
                        ['id' => 'GASNICE_WODNE_MGLOWE', 'nazwa' => 'Gaśnice wodne/mgłowe'],
                        ['id' => 'GASNICE_SPECJALNE', 'nazwa' => 'Gaśnice specjalne'],
                    ],
                ],
                ['id' => 'HYDRONETKI', 'nazwa' => 'Hydronetki'],
                ['id' => 'TLUMICE', 'nazwa' => 'Tłumice'],
                ['id' => 'KOCE_GASNICZE', 'nazwa' => 'Koce Gaśnicze'],
            ],
        ],
        [
            'id' => 'SRODKI_GASNICZE_KONCENTRATY_I_GOTOWE_DO_UZYCIA',
            'nazwa' => 'Środki Gaśnicze (Koncentraty i Gotowe Do Użycia)',
            'children' => [
                [
                    'id' => 'KONCENTRATY_PIANOTWORCZE',
                    'nazwa' => 'Koncentraty Pianotwórcze',
                    'children' => [
                        ['id' => 'KONCENTRATY_SYNTETYCZNE', 'nazwa' => 'Syntetyczne (np. AFFF)'],
                        ['id' => 'KONCENTRATY_BIALKOWE', 'nazwa' => 'Białkowe'],
                        ['id' => 'KONCENTRATY_FLUOROSYNTETYCZNE', 'nazwa' => 'Fluorosyntetyczne (AFFF-AR)'],
                        ['id' => 'KONCENTRATY_SPECJALISTYCZNE', 'nazwa' => 'Specjalistyczne (np. do pożarów lasów)'],
                    ],
                ],
                ['id' => 'INNE_SPECJALISTYCZNE_KONCENTRATY', 'nazwa' => 'Inne Specjalistyczne Koncentraty'],
                ['id' => 'PROSZKI_GASNICZE', 'nazwa' => 'Proszki Gaśnicze (na uzupełnienie gaśnic)'],
            ],
        ],
        [
            'id' => 'SPRZET_DO_WYTWARZANIA_I_PODAWANIA_PIANY',
            'nazwa' => 'Sprzęt do Wytwarzania i Podawania Piany',
            'children' => [
                [
                    'id' => 'PROPORCJONERY',
                    'nazwa' => 'Proporcjonery',
                    'children' => [
                        ['id' => 'PROPORCJONERY_LINIOWE', 'nazwa' => 'Proporcjonery liniowe'],
                        ['id' => 'PROPORCJONERY_INZEKTOROWE', 'nazwa' => 'Proporcjonery inżektorowe'],
                        ['id' => 'PROPORCJONERY_ZBIORNIKOWE', 'nazwa' => 'Proporcjonery zbiornikowe'],
                    ],
                ],
                [
                    'id' => 'WYTWORNICE_PIANY',
                    'nazwa' => 'Wytwornice Piany',
                    'children' => [
                        ['id' => 'WYTWORNICE_PIANY_CIEZKIEJ', 'nazwa' => 'Wytwornice piany ciężkiej'],
                        ['id' => 'WYTWORNICE_PIANY_SREDNIEJ', 'nazwa' => 'Wytwornice piany średniej'],
                        ['id' => 'WYTWORNICE_PIANY_LEKKIEJ', 'nazwa' => 'Wytwornice piany lekkiej'],
                        ['id' => 'GENERATORY_PIANY', 'nazwa' => 'Generatory piany'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'POMPY_POZARNICZE',
            'nazwa' => 'Pompy Pożarnicze',
            'children' => [
                [
                    'id' => 'MOTOPOMPY_POZARNICZE',
                    'nazwa' => 'Motopompy Pożarnicze',
                    'children' => [
                        ['id' => 'MOTOPOMPY_WYSOKOWYDAJNE', 'nazwa' => 'Motopompy wysokowydajne'],
                        ['id' => 'MOTOPOMPY_PLYWAJACE', 'nazwa' => 'Motopompy pływające'],
                        ['id' => 'MOTOPOMPY_SZLAMOWE', 'nazwa' => 'Motopompy szlamowe'], // Z uwagą na klasyfikację
                        ['id' => 'MOTOPOMPY_DO_PIANY', 'nazwa' => 'Motopompy do piany'],
                    ],
                ],
                [
                    'id' => 'DZIALKA_WODNE_I_PIANOWE',
                    'nazwa' => 'Działka Wodne/Pianowe',
                    'children' => [
                        ['id' => 'DZIALKA_PRZENOSNE', 'nazwa' => 'Działka przenośne'],
                        ['id' => 'DZIALKA_MONTOWANE_NA_POJESDZIE', 'nazwa' => 'Działka montowane na pojeździe'],
                        ['id' => 'DZIALKA_PIANOWE', 'nazwa' => 'Działka pianowe'],
                    ],
                ],
            ],
        ],
    ],
];