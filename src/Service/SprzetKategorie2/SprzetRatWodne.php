<?php

namespace App\Service\SprzetKategorie2;

class SprzetRatWodne {}

return [
   'id' => 'SPRZET_DO_RATOWNICTWA_WODNEGO',
            'nazwa' => 'Sprzęt do Ratownictwa Wodnego',
            'children' => [
                [
                    'id' => 'SPRZET_PLYWAJACY',
                    'nazwa' => 'Sprzęt Pływający',
                    'children' => [
                        ['id' => 'LODZ_RATOWNICZA', 'nazwa' => 'Łódź ratownicza'],
                        ['id' => 'PONTON_RATOWNICZY_Z_SILNIKIEM', 'nazwa' => 'Ponton ratowniczy z silnikiem'],
                        ['id' => 'PONTON_RATOWNICZY_BEZ_SILNIKA', 'nazwa' => 'Ponton ratowniczy bez silnika'],
                        ['id' => 'DESKA_RATOWNICZA', 'nazwa' => 'Deska Ratownicza'],
                        ['id' => 'SANIE_LODOWE', 'nazwa' => 'Sanie lodowe'],
                        ['id' => 'PAS_RATOWNICZY', 'nazwa' => 'Pas Ratowniczy (typu "węgorz")'],
                        ['id' => 'KOLO_RATUNKOWE', 'nazwa' => 'Koło ratunkowe'],
                        ['id' => 'KAMIZELKA_ASEKURACYJNA', 'nazwa' => 'Kamizelka asekuracyjna'],
                        ['id' => 'RZUTKA_RATOWNICZA', 'nazwa' => 'Rzutka ratownicza'],
                        ['id' => 'BOJKA_RATOWNICZA', 'nazwa' => 'Bojka ratownicza'],
                        ['id' => 'SKAFANDER_RATOWNICZY_SUCHY_Z_KAPTUREM', 'nazwa' => 'Skafander ratowniczy suchy z kapturem'],
                        ['id' => 'SKAFANDER_RATOWNICZY_SUCHY_BEZ_KAPTURA', 'nazwa' => 'Skafander ratowniczy suchy bez kaptura'],
                        ['id' => 'PIANKA_DO_PLYWANIA', 'nazwa' => 'Pianka do pływania'],
                        ['id' => 'UBRANIE_WYPORNOSCIOWE', 'nazwa' => 'Ubranie wypornościowe'],
                        ['id' => 'ZESTAW_ABC', 'nazwa' => 'Zestaw ABC (okulary/płetwy/fajka)'],
                        ['id' => 'LINA_RATOWNICZA_NA_BEBNIE', 'nazwa' => 'Lina ratownicza na bębnie'],
                        ['id' => 'KASKI_DO_RATOWNICTWA_WODNEGO', 'nazwa' => 'Kask do ratownictwa wodnego'],
                        ['id' => 'REKAWICE_DO_RATOWNICTWA_WODNEGO', 'nazwa' => 'Rękawice do ratownictwa wodnego'],
                        ['id' => 'NOZE_DO_RATOWNICTWA_WODNEGO', 'nazwa' => 'Nóż do ratownictwa wodnego'],
                        ['id' => 'NADMUCHIWANA_KAMIZELKA_RATUNKOWA', 'nazwa' => 'Nadmuchiwana kamizelka ratunkowa'],
                        ['id' => 'SAMOPOMPUJACA_KAMIZELKA_RATUNKOWA', 'nazwa' => 'Samopompująca kamizelka ratunkowa'],
                    ],
                ],
                [
                    'id' => 'UBRANIA_I_WYPOSAZENIE_INDYWIDUALNE_WODNE',
                    'nazwa' => 'Ubrania i Wyposażenie Indywidualne',
                    'children' => [
                        ['id' => 'SKAFANDRY_RATOWNICTWO_WODNE', 'nazwa' => 'Skafandry do ratownictwa wodnego'],
                        ['id' => 'KAMIZELKI_ASEKURACYJNE_RATUNKOWE', 'nazwa' => 'Kamizelki asekuracyjne/ratunkowe'],
                        ['id' => 'BUTY_DO_WODY_PLETWY', 'nazwa' => 'Buty do wody/płetwy'],
                        ['id' => 'KASKI_DO_RATOWNICTWA_WODNEGO', 'nazwa' => 'Kaski do ratownictwa wodnego'],
                    ],
                ],
                [
                    'id' => 'SPRZET_DO_DOSTĘPNOSCI_I_ZABEZPIECZENIA_WODNEGO',
                    'nazwa' => 'Sprzęt do Dostępności i Zabezpieczenia Wodnego',
                    'children' => [
                        ['id' => 'RZUTKI_RATOWNICZE_WODNE', 'nazwa' => 'Rzutki ratownicze (lina w worku)'],
                        ['id' => 'LINY_ASEKURACYJNE_WODNE', 'nazwa' => 'Liny asekuracyjne wodne (pływające)'],
                        ['id' => 'DRAZKI_TYCZKI_RATOWNICZE', 'nazwa' => 'Drążki/tyczki ratownicze'],
                        ['id' => 'KOTWICE_DO_LODZI', 'nazwa' => 'Kotwice do łodzi'],
                    ],
                ],
                [
                    'id' => 'SPRZET_DO_RATOWNICTWA_LODOWEGO',
                    'nazwa' => 'Sprzęt do Ratownictwa Lodowego',
                    'children' => [
                        ['id' => 'KOLCE_LODOWE', 'nazwa' => 'Kolce lodowe'],
                        ['id' => 'SANIE_LODOWE_DESKI_LODOWE', 'nazwa' => 'Sanie lodowe/deski lodowe'],
                        ['id' => 'ZESTAWY_ASEKURACYJNE_NA_LODZIE', 'nazwa' => 'Zestawy asekuracyjne na lodzie'],
                    ],
                ],
                [
                    'id' => 'SPRZET_NAWIGACYJNY_WODNY_SPECJALISTYCZNY',
                    'nazwa' => 'Sprzęt Nawigacyjny (specjalistyczny)',
                    'children' => [
                        ['id' => 'ECHOSONDY', 'nazwa' => 'Echosondy'],
                        ['id' => 'GLEBINOWE_LATARKI', 'nazwa' => 'Głębinowe latarki'],
                    ],
                ],
                [
                    'id' => 'SPRZET_DO_NURKOWANIA',
                    'nazwa' => 'Sprzęt do Nurkowania',
                    'children' => [
                        ['id' => 'APARATY_ODDECHOWE_NURKOWANIE', 'nazwa' => 'Aparaty oddechowe do nurkowania'],
                        ['id' => 'PIANKI_SUCHY_SKAFANDER_NURKOWY', 'nazwa' => 'Pianki/Suchy skafander nurkowy'],
                        ['id' => 'MASKA_FAJKA_PLETWY', 'nazwa' => 'Maska, fajka, płetwy'],
                        ['id' => 'NOZ_NURKOWY', 'nazwa' => 'Nóż nurkowy'],
                        ['id' => 'KOMPUTER_NURKOWY', 'nazwa' => 'Komputer nurkowy'],
                        ['id' => 'BOJKI_SYGNALIZACYJNE', 'nazwa' => 'Bojki sygnalizacyjne'],
                    ],
                ],
            ],
];