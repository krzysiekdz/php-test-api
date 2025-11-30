<?php

namespace App\Service\SprzetKategorie2;

class KatPojazdy2 {}

return [
    'id' => 'POJAZDY',
    'nazwa' => 'Pojazdy i Sprzęt Transportowy',
    'children' => [
        [
            'id' => 'POJ_GASNICZE',
            'nazwa' => 'Pojazdy Gaśnicze',
            'children' => [
                [
                    'id' => 'SAMOCHODY_CIEZKIE',
                    'nazwa' => 'Samochody Ciężkie',
                    'children' => [
                        ['id' => 'GCBA_40', 'nazwa' => 'Samochód gaśniczy ciężki GCBA 40'],
                        ['id' => 'GCBA_32', 'nazwa' => 'Samochód gaśniczy ciężki GCBA 32'],
                        ['id' => 'GCBA_24', 'nazwa' => 'Samochód gaśniczy ciężki GCBA 24'],
                        ['id' => 'GCBA_16', 'nazwa' => 'Samochód gaśniczy ciężki GCBA 16'],
                    ],
                ],
                [
                    'id' => 'SAMOCHODY_SREDNIE',
                    'nazwa' => 'Samochody Średnie',
                    'children' => [
                        ['id' => 'GBA_2_5_16', 'nazwa' => 'Samochód gaśniczy średni GBA 2,5/16'],
                        ['id' => 'GBA_2_5_24', 'nazwa' => 'Samochód gaśniczy średni GBA 2,5/24'],
                        ['id' => 'GBA_4_24', 'nazwa' => 'Samochód gaśniczy średni GBA 4/24'],
                        ['id' => 'GBA_6_32', 'nazwa' => 'Samochód gaśniczy średni GBA 6/32'],
                    ],
                ],
                [
                    'id' => 'SAMOCHODY_LEKKIE',
                    'nazwa' => 'Samochody Lekkie',
                    'children' => [
                        ['id' => 'GBM_0_8_6', 'nazwa' => 'Samochód gaśniczy lekki GBM 0,8/6'],
                        ['id' => 'GBM_1_5_8', 'nazwa' => 'Samochód gaśniczy lekki GBM 1,5/8'],
                        ['id' => 'GBM_2_5_16', 'nazwa' => 'Samochód gaśniczy lekki GBM 2,5/16'],
                        ['id' => 'QUAD_GASNICZY', 'nazwa' => 'Quad gaśniczy'],
                        ['id' => 'MOTOCYKL_GASNICZY', 'nazwa' => 'Motocykl gaśniczy'],
                    ],
                ],
                [
                    'id' => 'SAMOCHODY_SPECJALNE_GASNICZE',
                    'nazwa' => 'Samochody Specjalne Gaśnicze',
                    'children' => [
                        ['id' => 'SAMOCHOD_PROSZKOWY', 'nazwa' => 'Samochód gaśniczy proszkowy'],
                        ['id' => 'SAMOCHOD_PIANOWY', 'nazwa' => 'Samochód gaśniczy pianowy'],
                        ['id' => 'SAMOCHOD_GAZOWY', 'nazwa' => 'Samochód gaśniczy gazowy'],
                        ['id' => 'SAMOCHOD_LOTNISKOWY', 'nazwa' => 'Samochód gaśniczy lotniskowy'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'POJ_RATOWNICZE',
            'nazwa' => 'Pojazdy Ratownicze',
            'children' => [
                [
                    'id' => 'RATOWNICTWO_TECHNICZNE',
                    'nazwa' => 'Ratownictwo Techniczne',
                    'children' => [
                        ['id' => 'SLRt_LEKKI', 'nazwa' => 'Samochód ratownictwa technicznego lekki SLRt'],
                        ['id' => 'SRT_SREDNI', 'nazwa' => 'Samochód ratownictwa technicznego średni SRt'],
                        ['id' => 'SRT_CIEZKI', 'nazwa' => 'Samochód ratownictwa technicznego ciężki SRt'],
                        ['id' => 'DZWIG_SAMOCHODOWY', 'nazwa' => 'Dźwig samochodowy'],
                        ['id' => 'KOPARKA_RATOWNICZA', 'nazwa' => 'Koparka ratownicza'],
                    ],
                ],
                [
                    'id' => 'RATOWNICTWO_WODNE',
                    'nazwa' => 'Ratownictwo Wodne',
                    'children' => [
                        ['id' => 'SRW_LEKKI', 'nazwa' => 'Samochód ratownictwa wodnego lekki SRW'],
                        ['id' => 'SRW_SREDNI', 'nazwa' => 'Samochód ratownictwa wodnego średni SRW'],
                        ['id' => 'SRW_CIEZKI', 'nazwa' => 'Samochód ratownictwa wodnego ciężki SRW'],
                        ['id' => 'AMFIBIA_RATOWNICZA', 'nazwa' => 'Pojazd amfibia ratownicza'],
                    ],
                ],
                [
                    'id' => 'RATOWNICTWO_CHEMICZNE',
                    'nazwa' => 'Ratownictwo Chemiczne',
                    'children' => [
                        ['id' => 'SRC_LEKKI', 'nazwa' => 'Samochód ratownictwa chemicznego lekki SRC'],
                        ['id' => 'SRC_SREDNI', 'nazwa' => 'Samochód ratownictwa chemicznego średni SRC'],
                        ['id' => 'SRC_CIEZKI', 'nazwa' => 'Samochód ratownictwa chemicznego ciężki SRC'],
                        ['id' => 'DEKONTAMINACJA', 'nazwa' => 'Samochód dekontaminacyjny'],
                    ],
                ],
                [
                    'id' => 'RATOWNICTWO_WYSOKOSCIOWE',
                    'nazwa' => 'Ratownictwo Wysokościowe',
                    'children' => [
                        ['id' => 'SAMOCHOD_DRABINA_MECHANICZNA', 'nazwa' => 'Samochód z drabiną mechaniczną'],
                        ['id' => 'SAMOCHOD_DRABINA_HYDRAULICZNA', 'nazwa' => 'Samochód z drabiną hydrauliczną'],
                        ['id' => 'PODNOSNIK_HYDRAULICZNY_POZARNICZY', 'nazwa' => 'Podnośnik hydrauliczny pożarniczy'],
                        ['id' => 'PODEST_RUCHOMY_POZARNICZY', 'nazwa' => 'Podest ruchomy pożarniczy'],
                        ['id' => 'PODNOSNIK_KOLUMNOWY', 'nazwa' => 'Podnośnik kolumnowy'],
                    ],
                ],
                [
                    'id' => 'RATOWNICTWO_MEDYCZNE',
                    'nazwa' => 'Ratownictwo Medyczne',
                    'children' => [
                        ['id' => 'KARETKA_RATOWNICZA_P', 'nazwa' => 'Karetka ratownicza typu P'],
                        ['id' => 'KARETKA_RATOWNICZA_S', 'nazwa' => 'Karetka ratownicza typu S'],
                        ['id' => 'SRM_LEKKI', 'nazwa' => 'Samochód ratownictwa medycznego lekki SRM'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'POJ_SPECJALISTYCZNE',
            'nazwa' => 'Pojazdy Specjalistyczne',
            'children' => [
                [
                    'id' => 'DOWODZENIE_LACZNOSC',
                    'nazwa' => 'Dowodzenie i Łączność',
                    'children' => [
                        ['id' => 'SLD_LEKKI', 'nazwa' => 'Samochód łączności i dowodzenia lekki SLD'],
                        ['id' => 'SLD_SREDNI', 'nazwa' => 'Samochód łączności i dowodzenia średni SLD'],
                        ['id' => 'KONTENER_SZTABOWY', 'nazwa' => 'Kontener sztabowy mobilny'],
                        ['id' => 'MASZT_TELEKOMUNIKACYJNY', 'nazwa' => 'Samochód z masztem telekomunikacyjnym'],
                    ],
                ],
                [
                    'id' => 'OSWIETLENIE_ZASILANIE',
                    'nazwa' => 'Oświetlenie i Zasilanie',
                    'children' => [
                        ['id' => 'SOO_LEKKI', 'nazwa' => 'Samochód oświetlenia operacyjnego lekki SOO'],
                        ['id' => 'SOO_SREDNI', 'nazwa' => 'Samochód oświetlenia operacyjnego średni SOO'],
                        ['id' => 'AGREGAT_PRADOTWORCZY_MOBILNY', 'nazwa' => 'Agregat prądotwórczy mobilny'],
                        ['id' => 'MASZT_OSWIETLENIOWY', 'nazwa' => 'Samochód z masztem oświetleniowym'],
                    ],
                ],
                [
                    'id' => 'ZAOPATRZENIE_LOGISTYKA',
                    'nazwa' => 'Zaopatrzenie i Logistyka',
                    'children' => [
                        ['id' => 'SZ_LEKKI', 'nazwa' => 'Samochód zaopatrzeniowy lekki SZ'],
                        ['id' => 'SZ_SREDNI', 'nazwa' => 'Samochód zaopatrzeniowy średni SZ'],
                        ['id' => 'SZ_CIEZKI', 'nazwa' => 'Samochód zaopatrzeniowy ciężki SZ'],
                        ['id' => 'KUCHNIA_POLOWA_MOBILNA', 'nazwa' => 'Kuchnia polowa mobilna'],
                        ['id' => 'KONTENER_LOGISTYCZNY', 'nazwa' => 'Kontener logistyczny'],
                        ['id' => 'CYSTERNA_WODY', 'nazwa' => 'Cysterna wody pitnej'],
                    ],
                ],
                [
                    'id' => 'WARSZTATY_SERWIS',
                    'nazwa' => 'Warsztaty i Serwis',
                    'children' => [
                        ['id' => 'WARSZTAT_MOBILNY', 'nazwa' => 'Warsztat mobilny'],
                        ['id' => 'STACJA_TECHNICZNA', 'nazwa' => 'Stacja techniczna mobilna'],
                        ['id' => 'KOMPRESOROWNIA_MOBILNA', 'nazwa' => 'Kompresorownia mobilna'],
                        ['id' => 'HOLOWNIK_SPECJALISTYCZNY', 'nazwa' => 'Holownik specjalistyczny'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'PRZYCZEPY_NACZEPY',
            'nazwa' => 'Przyczepy i Naczepy',
            'children' => [
                [
                    'id' => 'PRZYCZEPY_TRANSPORTOWE',
                    'nazwa' => 'Przyczepy Transportowe',
                    'children' => [
                        ['id' => 'PRZYCZEPA_UNIWERSALNA', 'nazwa' => 'Przyczepa uniwersalna'],
                        ['id' => 'PRZYCZEPA_PLATFORMA', 'nazwa' => 'Przyczepa platforma'],
                        ['id' => 'PRZYCZEPA_SKRZYNIOWA', 'nazwa' => 'Przyczepa skrzyniowa'],
                        ['id' => 'PRZYCZEPA_CYSTERNA', 'nazwa' => 'Przyczepa cysterna'],
                    ],
                ],
                [
                    'id' => 'PRZYCZEPY_SPECJALISTYCZNE',
                    'nazwa' => 'Przyczepy Specjalistyczne',
                    'children' => [
                        ['id' => 'PRZYCZEPA_PODLODZIOWA', 'nazwa' => 'Przyczepa podłodziowa'],
                        ['id' => 'PRZYCZEPA_QUADOWA', 'nazwa' => 'Przyczepa do quadów'],
                        ['id' => 'PRZYCZEPA_MOTOCYKLOWA', 'nazwa' => 'Przyczepa do motocykli'],
                        ['id' => 'PRZYCZEPA_RATOWNICZA', 'nazwa' => 'Przyczepa ratownicza'],
                        ['id' => 'PRZYCZEPA_GAŚNICZA', 'nazwa' => 'Przyczepa gaśnicza'],
                    ],
                ],
                [
                    'id' => 'PRZYCZEPY_OSWIETLENIOWE',
                    'nazwa' => 'Przyczepy Oświetleniowe',
                    'children' => [
                        ['id' => 'PRZYCZEPA_MASZT_OSWIETLENIOWY', 'nazwa' => 'Przyczepa z masztem oświetleniowym'],
                        ['id' => 'PRZYCZEPA_AGREGAT_OSWIETLENIE', 'nazwa' => 'Przyczepa z agregatem i oświetleniem'],
                        ['id' => 'PRZYCZEPA_LED', 'nazwa' => 'Przyczepa oświetleniowa LED'],
                    ],
                ],
                [
                    'id' => 'NACZEPY_KONTENEROWE',
                    'nazwa' => 'Naczepy Kontenerowe',
                    'children' => [
                        ['id' => 'NACZEPA_PLATFORMA_KONTENEROWA', 'nazwa' => 'Naczepa platforma kontenerowa'],
                        ['id' => 'NACZEPA_NISKOPODWOZIOWA', 'nazwa' => 'Naczepa niskopodwoziowa'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'SPRZET_WODNY',
            'nazwa' => 'Sprzęt Wodny',
            'children' => [
                [
                    'id' => 'LODZIE_RATOWNICZE',
                    'nazwa' => 'Łodzie Ratownicze',
                    'children' => [
                        ['id' => 'LODZ_ALUMINIOWA_MALA', 'nazwa' => 'Łódź aluminiowa mała'],
                        ['id' => 'LODZ_ALUMINIOWA_SREDNIA', 'nazwa' => 'Łódź aluminiowa średnia'],
                        ['id' => 'LODZ_ALUMINIOWA_DUZA', 'nazwa' => 'Łódź aluminiowa duża'],
                        ['id' => 'LODZ_FIBERGLASS', 'nazwa' => 'Łódź z włókna szklanego'],
                        ['id' => 'LODZ_SZTYWNA_RIB', 'nazwa' => 'Łódź sztywna RIB'],
                    ],
                ],
                [
                    'id' => 'PONTONY_TRATWY',
                    'nazwa' => 'Pontony i Tratwy',
                    'children' => [
                        ['id' => 'PONTON_RATOWNICZY_MALY', 'nazwa' => 'Ponton ratowniczy mały'],
                        ['id' => 'PONTON_RATOWNICZY_SREDNI', 'nazwa' => 'Ponton ratowniczy średni'],
                        ['id' => 'PONTON_RATOWNICZY_DUZY', 'nazwa' => 'Ponton ratowniczy duży'],
                        ['id' => 'TRATWA_RATUNKOWA', 'nazwa' => 'Tratwa ratunkowa'],
                        ['id' => 'PONTON_MOTOROWY', 'nazwa' => 'Ponton motorowy'],
                    ],
                ],
                [
                    'id' => 'JEDNOSTKI_MOTOROWE',
                    'nazwa' => 'Jednostki Motorowe',
                    'children' => [
                        ['id' => 'LODZ_MOTOROWA_PATROL', 'nazwa' => 'Łódź motorowa patrolowa'],
                        ['id' => 'LODZ_MOTOROWA_RATOWNICZA', 'nazwa' => 'Łódź motorowa ratownicza'],
                        ['id' => 'SKUTER_WODNY_RATOWNICZY', 'nazwa' => 'Skuter wodny ratowniczy'],
                        ['id' => 'HOVER_CRAFT', 'nazwa' => 'Poduszkowiec ratowniczy'],
                    ],
                ],
                [
                    'id' => 'SPRZET_LODOWY',
                    'nazwa' => 'Sprzęt Lodowy',
                    'children' => [
                        ['id' => 'LODOLAM', 'nazwa' => 'Łódź lodołamacz'],
                        ['id' => 'SANIE_RATUNKOWE', 'nazwa' => 'Sanie ratunkowe'],
                        ['id' => 'HOVER_CRAFT_LODOWY', 'nazwa' => 'Poduszkowiec do akcji na lodzie'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'INNE_POJAZDY',
            'nazwa' => 'Inne Pojazdy',
            'children' => [
                [
                    'id' => 'POJAZDY_OSOBOWE',
                    'nazwa' => 'Pojazdy Osobowe',
                    'children' => [
                        ['id' => 'SAMOCHOD_OSOBOWY_SLUZBOWY', 'nazwa' => 'Samochód osobowy służbowy'],
                        ['id' => 'SAMOCHOD_TERENOWY', 'nazwa' => 'Samochód terenowy'],
                        ['id' => 'MIKROBUS_RATOWNICZY', 'nazwa' => 'Mikrobus ratowniczy'],
                        ['id' => 'BUS_TRANSPORTOWY', 'nazwa' => 'Bus transportowy'],
                    ],
                ],
                [
                    'id' => 'POJAZDY_GOSPODARCZE',
                    'nazwa' => 'Pojazdy Gospodarcze',
                    'children' => [
                        ['id' => 'SAMOCHOD_DOSTAWCZY', 'nazwa' => 'Samochód dostawczy'],
                        ['id' => 'CIEZAROWKA_TRANSPORTOWA', 'nazwa' => 'Ciężarówka transportowa'],
                        ['id' => 'TRAKTOR_Z_NARZEDZIAMI', 'nazwa' => 'Traktor z narzędziami'],
                    ],
                ],
                [
                    'id' => 'MASZYNY_BUDOWLANE',
                    'nazwa' => 'Maszyny Budowlane',
                    'children' => [
                        ['id' => 'KOPARKA_KOLOWA', 'nazwa' => 'Koparka kołowa'],
                        ['id' => 'KOPARKA_GASIENICOWA', 'nazwa' => 'Koparka gąsienicowa'],
                        ['id' => 'LADOWARKA_CZOLOWA', 'nazwa' => 'Ładowarka czołowa'],
                        ['id' => 'SPYCHACZ', 'nazwa' => 'Spychacz'],
                        ['id' => 'WALEC_DROGOWY', 'nazwa' => 'Walec drogowy'],
                    ],
                ],
            ],
        ],
    ],
];
