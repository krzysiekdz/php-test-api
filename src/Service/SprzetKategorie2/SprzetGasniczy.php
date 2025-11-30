<?php

namespace App\Service\SprzetKategorie2;

//gpt

class SprzetGasniczy {}

return [
    'id' => 'SPRZET_GASNICZY',
    'nazwa' => 'Sprzęt Gaśniczy',
    'icon' => 'fire-extinguisher',
    'children' => [
        [
            'id' => 'GASNICE',
            'nazwa' => 'Gaśnice przenośne i przewoźne',
            'children' => [
                ['id' => 'GASNICE_PROSZKOWE', 'nazwa' => 'Gaśnica proszkowa'],
                ['id' => 'GASNICE_SNIEGOWE', 'nazwa' => 'Gaśnica śniegowa (CO2)'],
                ['id' => 'GASNICE_PIANOWE', 'nazwa' => 'Gaśnica pianowa'],
                ['id' => 'GASNICE_WODNE', 'nazwa' => 'Gaśnica wodna'],
                ['id' => 'GASNICE_SPECJALISTYCZNE', 'nazwa' => 'Agregat gaśniczy'],
            ],
        ],
        [
            'id' => 'WEZE_POZARNICZE',
            'nazwa' => 'Węże pożarnicze',
            'children' => [
                [
                    'id' => 'WEZE_TLOCZNE',
                    'nazwa' => 'Węże tłoczne',
                    'children' => [
                        ['id' => 'WEZE_TLOCZNE_25', 'nazwa' => 'Wąż tłoczny W-25'],
                        ['id' => 'WEZE_TLOCZNE_25', 'nazwa' => 'Wąż tłoczny W-42'],
                        ['id' => 'WEZE_TLOCZNE_52', 'nazwa' => 'Wąż tłoczny W-52'],
                        ['id' => 'WEZE_TLOCZNE_75', 'nazwa' => 'Wąż tłoczny W-75'],
                        ['id' => 'WEZE_TLOCZNE_110', 'nazwa' => 'Wąż tłoczny W-110'],
                    ],
                ],
                [
                    'id' => 'WEZE_SSAWNE',
                    'nazwa' => 'Węże ssawne',
                    'children' => [
                        ['id' => 'WEZE_SSAWNE_75', 'nazwa' => 'Wąż ssawny W-75'],
                        ['id' => 'WEZE_SSAWNE_110', 'nazwa' => 'Wąż ssawny W-110'],
                    ],
                ],
                [
                    'id' => 'AKCESORIA_DO_WEZY',
                    'nazwa' => 'Akcesoria do węży',
                    'children' => [
                        ['id' => 'POKROWCE_DO_WEZY', 'nazwa' => 'Myjka do węży'],
                        ['id' => 'POKROWCE_DO_WEZY', 'nazwa' => 'Pokrowiec do węży'],
                        ['id' => 'LACZNIKI_WEZY', 'nazwa' => 'Łącznik do węży'],
                        ['id' => 'PRZEWIJAKI_DO_WEZY', 'nazwa' => 'Przewijak do węży'],
                        ['id' => 'NOSZAK_DO_WEZY', 'nazwa' => 'Noszak do węży'],
                        ['id' => 'SIODELKO_DO_WEZY', 'nazwa' => 'Siodełko do węży'],
                        ['id' => 'ZBIERACZ_DO_WEZY', 'nazwa' => 'Zbieracz'],
                        ['id' => 'PLYWAK_DO_WEZY', 'nazwa' => 'Pływak'],
                        ['id' => 'PODPINKA_LINKOWA_DO_WEZY', 'nazwa' => 'Podpinka linkowa'],
                        ['id' => 'MOSTKI_PRZEJAZDOWE_DO_WEZY', 'nazwa' => 'Mostki przejazdowe'],
                        ['id' => 'PRZEKLACZNIK_DO_WEZY_W_25', 'nazwa' => 'Przełącznik do węży / redukcja (W-25/W-52)'],
                        ['id' => 'PRZEKLACZNIK_DO_WEZY_W_52', 'nazwa' => 'Przełącznik do węży / redukcja (W-52/W-75)'],
                        ['id' => 'PRZEKLACZNIK_DO_WEZY_W_75', 'nazwa' => 'Przełącznik do węży / redukcja (W-75/W-110)'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'ARMATURA_WODNA',
            'nazwa' => 'Armatura wodna',
            'children' => [
                [
                    'id' => 'PRADOWNICE',
                    'nazwa' => 'Prądownice',
                    'children' => [
                        ['id' => 'PRADOWNICE_PROSTE', 'nazwa' => 'Prądownica prosta'],
                        ['id' => 'PRADOWNICE_TURBO', 'nazwa' => 'Prądownica turbo'],
                        ['id' => 'PRADOWNICE_PIANOWE', 'nazwa' => 'Prądownica pianowa'],
                        ['id' => 'PRADOWNICE_WYSOKOCISNIENIOWE', 'nazwa' => 'Prądownica wysokociśnieniowa'],
                        ['id' => 'WYTWORNICE_PIANOWE', 'nazwa' => 'Wytwornica pianowa'],
                        ['id' => 'NAKLADKI_DO_PIANY_CIEZKIEJ', 'nazwa' => 'Nakładka do piany ciężkiej'],
                        ['id' => 'NAKLADKI_DO_PIANY_SREDNIEJ', 'nazwa' => 'Nakładka do piany średniej'],
                        ['id' => 'STOJAK_HYDRANTOWY', 'nazwa' => 'Stojak hydrantowy'],
                        ['id' => 'KLUCZ_DO_STOJAKA_HYDRANTOWEGO', 'nazwa' => 'Klucz do stojaka hydrantowego'],
                        ['id' => 'KLUCZ_DO_LACZNIKOW_WEZY_STALOWY', 'nazwa' => 'Klucz do łączników węży stalowy'],
                        ['id' => 'KLUCZ_DO_LACZNIKOW_WEZY_ALUMINIOWY', 'nazwa' => 'Klucz do łączników węży aluminiowy'],
                        ['id' => 'PODPINKA_PIANKOWA', 'nazwa' => 'Podpinka piankowa'],
                    ],
                ],
                [
                    'id' => 'ROZDZIELACZE',
                    'nazwa' => 'Rozdzielacze',
                    'children' => [
                        ['id' => 'ROZDZIELACZE_STANDARD', 'nazwa' => 'Rozdzielacz kulowy'],
                        ['id' => 'ROZDZIELACZE_SPECJALNE', 'nazwa' => 'Rozdzielacz grzybkowy'],
                    ],
                ],
                ['id' => 'ZBIERACZE', 'nazwa' => 'Zbieracz'],
                ['id' => 'SMOKI_SSAWNE', 'nazwa' => 'Smok ssawny prosty'],
                ['id' => 'SMOKI_SSAWNE', 'nazwa' => 'Smok ssawny skośny'],
                ['id' => 'ZASYSACZE', 'nazwa' => 'Zasysacz liniowy'],
                ['id' => 'ZASYSACZE', 'nazwa' => 'Wąż do zasysacza liniowego'],
                ['id' => 'NASADY_I_KLUCZE', 'nazwa' => 'Nasady i klucze hydrantowe'],
                ['id' => 'KURTYNY_WODNE', 'nazwa' => 'Kurtyna wodna'],
            ],
        ],
        [
            'id' => 'POMPY_POZARNICZE',
            'nazwa' => 'Pompy pożarnicze',
            'children' => [
                ['id' => 'MOTOPOMPY_POZARNICZE', 'nazwa' => 'Motopompa pożarnicza'],
                ['id' => 'POMPY_SZLAMOWE', 'nazwa' => 'Pompa szlamowa'],
                ['id' => 'POMPY_ELEKTRYCZNE', 'nazwa' => 'Pompa elektryczna zwykła'],
                ['id' => 'POMPY_ELEKTRYCZNE_SPEC', 'nazwa' => 'Pompa elektryczna specjalistyczna'],
                ['id' => 'POMPY_PLYWAJACE', 'nazwa' => 'Pompa pływająca'],
                ['id' => 'POMPY_SZYBKIEGO_NALADOWANIA', 'nazwa' => 'Pompa wysokiej wydajności'],
            ],
        ],
        [
            'id' => 'DZIALKA_GASNICZE',
            'nazwa' => 'Działko wodno-pianowe',
            'children' => [
                ['id' => 'DZIALKA_PRZENOSNE', 'nazwa' => 'Działko wodno pianowe przenośne'],
                ['id' => 'DZIALKA_POJAZDOWE', 'nazwa' => 'Działko wodno pianowe pojazdowe'],
                ['id' => 'DZIALKA_STEROWANE_RECZNIE', 'nazwa' => 'Działko wodno pianowe sterowane ręcznie'],
                ['id' => 'DZIALKA_PIANOWE_ZDALNE', 'nazwa' => 'Działko wodno pianowe zdalne'],
            ],
        ],
        [
            'id' => 'ZESTAWY_PIANOTWORCZE',
            'nazwa' => 'Zestawy pianotwórcze',
            'children' => [
                ['id' => 'MIESZACZE_LINIOWE', 'nazwa' => 'Mieszacze liniowe'],
                ['id' => 'PRADOWNICE_PIANOTWORCZE', 'nazwa' => 'Prądownice pianowe'],
                ['id' => 'ZBIORNIKI_SRODKA', 'nazwa' => 'Zbiorniki ze środkiem pianotwórczym'],
                ['id' => 'ZASYSACZE_RECZNE', 'nazwa' => 'Zasysacze ręczne'],
            ],
        ],
        [
            'id' => 'HYDRONETKI_I_TLUMICE',
            'nazwa' => 'Hydronetki i tłumice',
            'children' => [
                ['id' => 'HYDRONETKI_METALOWE', 'nazwa' => 'Hydronetka metalowa'],
                ['id' => 'HYDRONETKI_PLASTIKOWE', 'nazwa' => 'Hydronetka plastikowa'],
                ['id' => 'HYDRONETKI_PLECAKOWE', 'nazwa' => 'Hydronetka plecakowa'],
                ['id' => 'TLUMICE_GUMOWE', 'nazwa' => 'Tłumica gumowa'],
                ['id' => 'TLUMICE_STALOWE', 'nazwa' => 'Tłumica stalowa'],
            ],
        ],
        [
            'id' => 'SRODKI_GASNICZE',
            'nazwa' => 'Zapas środków gaśniczych',
            'children' => [
                ['id' => 'PIANA_AFFF', 'nazwa' => 'Piana AFFF'],
                ['id' => 'PIANA_S', 'nazwa' => 'Piana S'],
                ['id' => 'PROSZKI_GASNICZE', 'nazwa' => 'Proszki gaśnicze'],
                ['id' => 'CO2', 'nazwa' => 'Butle CO₂'],
                ['id' => 'WODA_DEMINERALIZOWANA', 'nazwa' => 'Woda demineralizowana'],
            ],
        ],
    ],
];
