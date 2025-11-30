<?php

namespace App\Service\SprzetKategorie2;

class SprzetRatTech {}

return [
    'id' => 'SPRZET_TECHNICZNY_RATOWNICZY',
    'nazwa' => 'Sprzęt Ratowniczo-Techniczny',
    'children' => [

        // 1. Sprzęt hydrauliczny
        [
            'id' => 'HYDRAULIKA',
            'nazwa' => 'Sprzęt hydrauliczny',
            'children' => [
                // ['id' => 'HYDRAULIKA_NOZYCE_RECZNE', 'nazwa' => 'Nożyce ręczne'],
                ['id' => 'HYDRAULIKA_NOZYCE_AKU', 'nazwa' => 'Nożyce akumulatorowe'],
                ['id' => 'HYDRAULIKA_NOZYCE_HYDRAULICZNE', 'nazwa' => 'Nożyce hydrauliczne'],
                ['id' => 'HYDRAULIKA_NOZYCO_ROZPIERACZ', 'nazwa' => 'Nożyco-rozpieracz'],
                ['id' => 'HYDRAULIKA_ROZPIERACZE_RAM', 'nazwa' => 'Rozpieracz ramieniowy'],
                ['id' => 'HYDRAULIKA_OBCINACZ_PEDALOW', 'nazwa' => 'Obcinacz hydrauliczny do pedałów'],
                ['id' => 'HYDRAULIKA_POMPA_RECZNA', 'nazwa' => 'Hydrauliczna pompa ręczna'],
                ['id' => 'ROZPIERACZ_TELESKOPOWY_HYDRAULICZNY', 'nazwa' => 'Rozpieracz teleskopowy hydrauliczny'],
                ['id' => 'HYDRAULIKA_ROZPIERACZE_AKU', 'nazwa' => 'Rozpieracz teleskopowy akumulatorowy'],
                ['id' => 'HYDRAULIKA_WSPORNIK_PROGOWY', 'nazwa' => 'Wspornik progowy'],
                ['id' => 'HYDRAULIKA_POMPA_HYDRAULICZNA', 'nazwa' => 'Pompa hydrauliczna'],
                ['id' => 'HYDRAULIKA_WAZ_HYDRAULICZNY_DWUKABLOWY', 'nazwa' => 'Wąż hydrauliczny dwukablowy'],
                ['id' => 'HYDRAULIKA_WAZ_HYDRAULICZNY_CORE', 'nazwa' => 'Wąż hydrauliczny CORE'],
                ['id' => 'WYWAZARKA_DRZWI', 'nazwa' => 'Wyważarka drzwi'],
                ['id' => 'ZESTAW_KONCOWEK_WYMIENNYCH', 'nazwa' => 'Zestaw końcówek wymiennych do narzędzi'],
            ],
        ],

        // 2. Sprzęt pneumatyczny
        [
            'id' => 'PNEUMATYKA',
            'nazwa' => 'Sprzęt pneumatyczny',
            'children' => [
                ['id' => 'PNEUMATYKA_PODUSZKI_NISKIE', 'nazwa' => 'Poduszka pneumatyczna niskociśnieniowa'],
                ['id' => 'PNEUMATYKA_PODUSZKI_WYSOKIE', 'nazwa' => 'Poduszka pneumatyczna wysokociśnieniowa'],
                ['id' => 'STEROWNIK_POJEDYNCZY', 'nazwa' => 'Sterownik pojedynczy'],
                ['id' => 'STEROWNIK_PODWOJNY', 'nazwa' => 'Sterownik podwójny z manometrami'],
                ['id' => 'REDUKTOR_BUTLI_SRUBA_NASTAWNA', 'nazwa' => 'Reduktor butli ze śrubą nastawną'],
                ['id' => 'REDUKTOR_BUTLI_200_300_BAR', 'nazwa' => 'Reduktor butli 200/300 bar'],
                ['id' => 'ZAWOR_ODCINAJACY_Z_WEZEM_DWUMETROWYM', 'nazwa' => 'Zawór odcinający z wężem dwumetrowym'],
                ['id' => 'WAZ_ZASILAJACY', 'nazwa' => 'Wąż zasilający'],
                ['id' => 'KOREK_PNEUMATYCZNY', 'nazwa' => 'Korek pneumatyczny'],
            ],
        ],

        // 3. Sprzęt mechaniczny i ręczny
        [
            'id' => 'NARZEDZIA_MECHANICZNE',
            'nazwa' => 'Sprzęt mechaniczny',
            'children' => [
                ['id' => 'MLOTY_UDAROWE', 'nazwa' => 'Młot udarowy'],
                ['id' => 'PILY_DO_BETONU_I_STALI', 'nazwa' => 'Piła do betonu i stali'],
                ['id' => 'PILY_SPALINOWE_DO_DREWNA', 'nazwa' => 'Piła spalinowa do drewna'],
                ['id' => 'PILY_RATOWNICZE', 'nazwa' => 'Piła ratownicza'],
                ['id' => 'PILY_SZABLASTE', 'nazwa' => 'Piła szablasta'],
                ['id' => 'PILY_DO_SZYB', 'nazwa' => 'Piła do szyb'],
                ['id' => 'PILY_DO_METALU', 'nazwa' => 'Piła do metalu'],
            ],
        ],


        // 4. Zestawy ratownicze
        [
            'id' => 'ZESTAWY_RATOWNICZE',
            'nazwa' => 'Zestawy do ratownictwa technicznego',
            'children' => [
                ['id' => 'RAT_TECH_STABILIZACJA', 'nazwa' => 'Zestaw do stabilizacji pojazdów (kliny schodkowe, kliny trójkątne, podkłady)'],
                ['id' => 'RAT_TECH_SZYBY_MLOTEK', 'nazwa' => 'Zestaw do usuwania szyb'],
                ['id' => 'RAT_TECH_DROGOWE', 'nazwa' => 'Zestaw do ratownictwa drogowego'],
                ['id' => 'RAT_TECH_DREWNO', 'nazwa' => 'Zestaw drewna do stabilizacji pojazdów'],
            ],
        ],

        ['id' => 'OSW_AGREGATY', 'nazwa' => 'Agregat prądotwórczy'],

        // 5. Oświetlenie
        [
            'id' => 'OSWIETLENIE_ZASILANIE',
            'nazwa' => 'Oświetlenie',
            'children' => [
                ['id' => 'OSW_MASZTY', 'nazwa' => 'Maszt oświetleniowy'],
                ['id' => 'OSW_LAMPY_STOJACE', 'nazwa' => 'Lampa stojąca'],
                ['id' => 'OSW_NASWIETLACZE', 'nazwa' => 'Reflektor i naświetlacz LED'],
                ['id' => 'OSW_PRZEDLUZACZE', 'nazwa' => 'Przedłużacz i rozdzielnia elektryczna'],
            ],
        ],

        // 6. Wyciąganie i holowanie
        [
            'id' => 'WYCIAGANIE_HOLOWANIE',
            'nazwa' => 'Sprzęt do wyciągania i holowania',
            'children' => [
                ['id' => 'WYCIAGARKI_LINA_STALOWA', 'nazwa' => 'Lina stalowa'],
                ['id' => 'WYCIAGARKI_PAS_TRANSPORTOWY', 'nazwa' => 'Pas transportowy'],
                ['id' => 'WYCIAGARKI_LINA_HOLOWNICZA', 'nazwa' => 'Lina holownicza'],
                ['id' => 'WYCIAGARKI_HOL_SZTYWNY', 'nazwa' => 'Hol sztywny'],
                ['id' => 'WYCIAGARKI_KIFOR', 'nazwa' => 'Kifor'],
                ['id' => 'WYCIAGARKI_ZBLOCZE', 'nazwa' => 'Zblocze'],
                ['id' => 'WYCIAGARKI_LANCUCH', 'nazwa' => 'Łańcuch'],
                ['id' => 'WYCIAGARKI_ELEKTRYCZNE', 'nazwa' => 'Wyciągarka elektryczna'],
                ['id' => 'WYCIAGARKI_RECZNE', 'nazwa' => 'Wyciągarka ręczna'],
                ['id' => 'WYCIAGARKI_KARABINCZYK', 'nazwa' => 'Karabińczyk'],
                ['id' => 'WYCIAGARKI_KAUSZA', 'nazwa' => 'Kausza'],
                ['id' => 'WYCIAGARKI_SZEKLA', 'nazwa' => 'Szekla'],


                // ['id' => 'WYCIAGARKI_ELEKTRYCZNE', 'nazwa' => 'Wyciągarki elektryczne'],
                // ['id' => 'WYCIAGARKI_HYDRAULICZNE', 'nazwa' => 'Wyciągarki hydrauliczne'],
                // ['id' => 'LINY_HOLOWNICZE', 'nazwa' => 'Liny i pasy holownicze'],
                // ['id' => 'BLOCZKI_KARABINKI', 'nazwa' => 'Zblocza i karabinki'],
            ],
        ],

        // 7. Sprzęt do cięcia i przebijania
        [
            'id' => 'CIECIE_PRZEBIJANIE',
            'nazwa' => 'Podręczny sprzęt burzący',
            'children' => [
                ['id' => 'NOZYCE_BLACHY', 'nazwa' => 'Nożyce do blachy'],
                ['id' => 'NOZYCE_DO_PRETOW', 'nazwa' => 'Nożyce do prętów'],
                ['id' => 'NARZEDZIE_HALIGAN', 'nazwa' => 'Narzędzie Haligan'],
                ['id' => 'PRZECINAK', 'nazwa' => 'Przecinak'],
                ['id' => 'KILOF', 'nazwa' => 'Kilof'],
                ['id' => 'INOPUR_STRAZACKI', 'nazwa' => 'Inopur strażacki'],
                ['id' => 'MLOTY_WYBURZENIOWE', 'nazwa' => 'Młot wyburzeniowy'],
                ['id' => 'LOM', 'nazwa' => 'Łom'],
                ['id' => 'PRZECINAK', 'nazwa' => 'Przecinak'],
                ['id' => 'TOPOREK_RATOWNICZY', 'nazwa' => 'Toporek ratowniczy'],
                ['id' => 'MLOTY_UDAROWE', 'nazwa' => 'Młot udarowy'],
                ['id' => 'SIEKIERY_STRAZACKIE', 'nazwa' => 'Siekiera strażacka'],
                ['id' => 'WIERTARKI', 'nazwa' => 'Wiertarka'],
                ['id' => 'WIERTARKO_WKRETARKI', 'nazwa' => 'Wiertarko-wkrętarka'],
                ['id' => 'LOPATY', 'nazwa' => 'Łopata'],
                ['id' => 'LOPATY_SZUFLA', 'nazwa' => 'Łopata szufla'],
                ['id' => 'LOPATY_SZTYCHOWKA', 'nazwa' => 'Łopata sztychówka'],
                ['id' => 'WIDLY', 'nazwa' => 'Widły'],
                ['id' => 'MIOTLA_ULICZNICA', 'nazwa' => 'Miotła ulicznica'],
                ['id' => 'KLUCZ_NASTAWNY_ZABA', 'nazwa' => 'Klucz nastawny ŻABA'],
                ['id' => 'BOSAK_PODRECZNY', 'nazwa' => 'Bosak podręczny'],
                ['id' => 'LAPKA_DO_GWOZDZI', 'nazwa' => 'Łapka do gwoździ'],
            ],
        ],

        // 8. Narzędzia pomiarowe i oznakowanie
        [
            'id' => 'POMIARY_OZNAKOWANIE',
            'nazwa' => 'Sprzęt pomiarowy',
            'children' => [
                ['id' => 'POMIARY_LASERY', 'nazwa' => 'Dalmierze laserowe'],
                ['id' => 'POMIARY_TASMY', 'nazwa' => 'Taśmy miernicze'],
                ['id' => 'POMIARY_TERMOMETRY', 'nazwa' => 'Pirometry / Termometry'],
                ['id' => 'POMIARY_KAMERY', 'nazwa' => 'Kamery termowizyjne'],
                ['id' => 'POMIARY_KOLA_MIERNICZE', 'nazwa' => 'Koła miernicze'],
                ['id' => 'POMIARY_DETEKTORY_WIELOGAZ', 'nazwa' => 'Detektory wielogazowe'],
                ['id' => 'POMIARY_EKSPLOZYMETRY', 'nazwa' => 'Eksplozymetry'],
                ['id' => 'POMIARY_RADIOMETRY', 'nazwa' => 'Radiometry'],

                
            ],
        ],

        [
            'id' => 'POMIARY_OZNAKOWANIE_OSTRZEGAWCZY',
            'nazwa' => 'Sprzęt ostrzegawczy',
            'children' => [
                ['id' => 'PACHOLKI_DROGOWE', 'nazwa' => 'Pachołki drogowe', 'children' => [
                    ['id' => 'PACHOLKI_DROGOWE_SZTYWNE', 'nazwa' => 'Sztywne'],
                    ['id' => 'PACHOLKI_DROGOWE_ROZKLADANE', 'nazwa' => 'Rozkładane'],
                    ['id' => 'PACHOLKI_DROGOWE_ROZKLADANE_2', 'nazwa' => 'Rozkładane z lampą błyskową'],
                ]],
                ['id' => 'OZNAKOWANIE_TASMY', 'nazwa' => 'Taśmy ostrzegawcze'],
                ['id' => 'OZNAKOWANIE_OSWIETLENIE', 'nazwa' => 'Światła błyskowe', 'children' => [
                    ['id' => 'FLARY_BLYSKOWE', 'nazwa' => 'Flary błyskowe / ostrzegawcze'],
                    ['id' => 'LAMPY_ZMIERZCHOWE', 'nazwa' => 'Lampy zmierzchowe'],
                    ['id' => 'LAMPY_SYGNALIZACYJNE', 'nazwa' => 'Lampy sygnalizacyjne'],
                    ['id' => 'LAMPY_OSTRZEGAWCZE', 'nazwa' => 'Lampy ostrzegawcze'],
                    ['id' => 'KRAZKI_OSTRZEGAWCZE_LED', 'nazwa' => 'Krążki ostrzegawcze LED'],
                ], 
                ['id' => 'KAMIZELKI_ODBLASKOWE', 'nazwa' => 'Kamizelki odblaskowe'],
                ['id' => 'MEGAFONY', 'nazwa' => 'Megafony'],
                ['id' => 'ZNAKI_DROGOWE', 'nazwa' => 'Znaki drogowe' , 'children' => [
                    ['id' => 'ZNAKI_DROGOWE_WYPADEK', 'nazwa' => 'Znak drogowy WYPADEK'],
                ]],
                ['id' => 'PARAWANY_OCHRONNE', 'nazwa' => 'Parawany ochronne'],
                ['id' => 'KIEROWANIE_RUCHEM', 'nazwa' => 'Kierowanie ruchem', 'children' => [
                    ['id' => 'LIZAK_DO_KIEROWANIA_RUCHEM_ZWYKLY', 'nazwa' => 'Lizak do kierowania ruchem zwykły'],
                    ['id' => 'LIZAK_DO_KIEROWANIA_RUCHEM_PODSWIETLANY', 'nazwa' => 'Lizak do kierowania ruchem podświetlany'],
                ]],
            ],
            ],
        ],

        [
            'id' => 'POMIARY_OZNAKOWANIE_DIELEKTRYCZNY',
            'nazwa' => 'Sprzęt ochronny / dielektryczny',
            'children' => [
                ['id' => 'POMIARY_REKAWICE_DIELEKTRYCZNE', 'nazwa' => 'Rękawice dielektryczne'],
                ['id' => 'POMIARY_POLBUTY_DIELEKTRYCZNE', 'nazwa' => 'Półbuty i kalosze dielektryczne'],
                ['id' => 'POMIARY_DRAZKI_DIELEKTRYCZNE', 'nazwa' => 'Drążki dielektryczne'],
                ['id' => 'POMIARY_KLESZCZE_DIELEKTRYCZNE', 'nazwa' => 'Kleszcze dielektryczne'],
                ['id' => 'POMIARY_WSKAZNIKI_DIELEKTRYCZNE', 'nazwa' => 'Wskaźniki napięcia drążkowe i ręczne'],
            ],
        ],

    ],
];
