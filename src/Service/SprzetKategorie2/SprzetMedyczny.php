<?php
namespace App\Service\SprzetKategorie2;

//gemini

class SprzetMedyczny {}

return [
    'id' => 'SPRZET_MEDYCZNY',
    'nazwa' => 'Sprzęt Medyczny',
    'children' => [
        [
            'id' => 'SPRZET_DO_OCENY_I_MONITOROWANIA_STANU_POSZKODOWANEGO',
            'nazwa' => 'Sprzęt do Oceny i Monitorowania Stanu Poszkodowanego',
            'children' => [
                [
                    'id' => 'DIAGNOSTYKA_PODSTAWOWA',
                    'nazwa' => 'Diagnostyka Podstawowa',
                    'children' => [
                        ['id' => 'CISNIENIOMIERZ', 'nazwa' => 'Ciśnieniomierz'],
                        ['id' => 'STETOSKOP', 'nazwa' => 'Stetoskop'],
                        ['id' => 'PULSOKSYMETR', 'nazwa' => 'Pulsoksymetr'],
                        ['id' => 'GLUKOMETR', 'nazwa' => 'Glukometr'],
                        ['id' => 'TERMOMETR', 'nazwa' => 'Termometr'],
                        ['id' => 'LATARKA_DIAGNOSTYCZNA', 'nazwa' => 'Latarka diagnostyczna'],
                    ],
                ],
                [
                    'id' => 'ZESTAWY_DO_OCENY_WYPADKU_TRIAGE',
                    'nazwa' => 'Zestawy do Oceny Wypadku/Triage',
                    'children' => [
                        ['id' => 'NOZYCZKI_RATOWNICZE_UBRANIOWE', 'nazwa' => 'Nożyczki ratownicze/ubraniowe'],
                        ['id' => 'REKAWICZKI_JEDNORAZOWE', 'nazwa' => 'Rękawiczki jednorazowe'],
                        ['id' => 'MASECZKI_CHIRURGICZNE_FFP2', 'nazwa' => 'Maseczki chirurgiczne/FFP2'],
                        ['id' => 'OKULARY_OCHRONNE_PRZYLBICE', 'nazwa' => 'Okulary ochronne/przyłbice'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'SPRZET_DO_UDROZNIANIA_DROG_ODDECHOWYCH_I_TLENOTERAPII',
            'nazwa' => 'Sprzęt do Udrożniania Dróg Oddechowych i Tlenoterapii',
            'children' => [
                [
                    'id' => 'ZESTAWY_DO_UDROZNIANIA_DROG_ODDECHOWYCH',
                    'nazwa' => 'Zestawy do Udrożniania Dróg Oddechowych',
                    'children' => [
                        ['id' => 'RURKI_USTNO_GARDLOWE_GUEDELA', 'nazwa' => 'Rurki ustno-gardłowe (Guedela)'],
                        ['id' => 'RURKI_NOSOWO_GARDLOWE_NPC', 'nazwa' => 'Rurki nosowo-gardłowe (NPC)'],
                        ['id' => 'WOREK_SAMOROZPREZALNY_AMBU_BAG', 'nazwa' => 'Worek samorozprężalny (ambu-bag)'],
                        ['id' => 'SSAKI_RECZNE', 'nazwa' => 'Ssaki ręczne'],
                        ['id' => 'SSAKI_ELEKTRYCZNE', 'nazwa' => 'Ssaki elektryczne'],
                        ['id' => 'CEWNIKI_DO_ODSYSANIA', 'nazwa' => 'Cewniki do odsysania'],
                        ['id' => 'MASECZKI_DO_RESUSCYTACJI_RATOWNICZE', 'nazwa' => 'Maseczki do resuscytacji/ratownicze'], // Dodano
                    ],
                ],
                [
                    'id' => 'SPRZET_DO_TLENOTERAPII',
                    'nazwa' => 'Sprzęt do Tlenoterapii',
                    'children' => [
                        ['id' => 'BUTLE_TLENOWE', 'nazwa' => 'Butle tlenowe'],
                        ['id' => 'REDUKTORY_TLENOWE_Z_PRZEPLYWOMIERZEM', 'nazwa' => 'Reduktory tlenowe z przepływomierzem'],
                        ['id' => 'MASKI_TLENOWE', 'nazwa' => 'Maski tlenowe'],
                        ['id' => 'WASY_TLENOWE_KANIULE_DONOSOWE', 'nazwa' => 'Wąsy tlenowe (kaniule donosowe)'],
                        ['id' => 'NAWILZACZE_TLENU', 'nazwa' => 'Nawilżacze tlenu'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'SPRZET_DO_TAMOWANIA_KROWOTOKOW_I_OPATRYWANIA_RAN',
            'nazwa' => 'Sprzęt do Tamowania Krwotoków i Opatrywania Ran',
            'children' => [
                [
                    'id' => 'ZESTAWY_OPATRUNKOWE',
                    'nazwa' => 'Zestawy Opatrunkowe',
                    'children' => [
                        ['id' => 'GAZA_JALOWA', 'nazwa' => 'Gaza jałowa'],
                        ['id' => 'BANDAZ_MEDYCZNY', 'nazwa' => 'Bandaże'],
                        ['id' => 'OPASKI_UCISKOWE_TAKTYCZNE', 'nazwa' => 'Opaski uciskowe (taktyczne, stazy)'],
                        ['id' => 'PLASTERY', 'nazwa' => 'Plastry'],
                        ['id' => 'FOLIE_NA_RANY', 'nazwa' => 'Folie na rany'],
                        ['id' => 'CHUSTA_TROJKATNA', 'nazwa' => 'Chusta trójkątna'],
                        ['id' => 'JALOWE_PAKIETY_MEDYCZNE', 'nazwa' => 'Jałowe pakiety medyczne'],
                    ],
                ],
                [
                    'id' => 'MATERIALY_ANTYSEPTYCZNE_I_DEZYNFEKCYJNE',
                    'nazwa' => 'Materiały Antyseptyczne i Dezynfekujące',
                    'children' => [
                        ['id' => 'PLYNY_DO_DEZYNFEKCJI_RAK', 'nazwa' => 'Płyny do dezynfekcji rąk'],
                        ['id' => 'CHUSTECZKI_DEZYNFEKCYJNE', 'nazwa' => 'Chusteczki dezynfekcyjne'],
                        ['id' => 'SOL_FIZJOLOGICZNA', 'nazwa' => 'Sól fizjologiczna'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'SPRZET_DO_UNIEMOZNIA_I_TRANSPORTU_POSZKODOWANYCH',
            'nazwa' => 'Sprzęt do Unieruchamiania i Transportu Poszkodowanych',
            'children' => [
                [
                    'id' => 'SPRZET_DO_UNIEMOZNIA_KONCZYN_I_KRĘGOSŁUPA',
                    'nazwa' => 'Sprzęt do Unieruchamiania Kończyn i Kręgosłupa',
                    'children' => [
                        ['id' => 'KOLNIERZE_ORTOPEDYCZNE', 'nazwa' => 'Kołnierze ortopedyczne'],
                        ['id' => 'SZYN_KRAMERA', 'nazwa' => 'Szyny Kramera'],
                        ['id' => 'SZYN_SPLINT', 'nazwa' => 'Szyny SPLINT'],
                        ['id' => 'DESKA_ORTOPEDYCZNA', 'nazwa' => 'Deska ortopedyczna'],
                        ['id' => 'KAMIZELKA_KED', 'nazwa' => 'Kamizelka KED'],
                        ['id' => 'MATERAC_PROZNIOWY', 'nazwa' => 'Materac próżniowy'],
                    ],
                ],
                [
                    'id' => 'SPRZET_DO_TRANSPORTU_MEDYCZNEGO',
                    'nazwa' => 'Sprzęt do Transportu',
                    'children' => [
                        ['id' => 'NOSZE_PLACHTOWE_ZWIJANE', 'nazwa' => 'Nosze płachtowe/zwijane'],
                        ['id' => 'NOSZE_PODBIERAKOWE_LOPATKOWE', 'nazwa' => 'Nosze podbierakowe/łopatkowe'],
                        ['id' => 'KRZESELKO_TRANSPORTOWE', 'nazwa' => 'Krzesełko transportowe'],
                        ['id' => 'ZESTAWY_TRANSPORTOWE_DO_DESKI', 'nazwa' => 'Zestawy transportowe do deski'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'SPRZET_SPECJALISTYCZNY_I_DODATKOWY_KPP_ZAAWANSOWANY',
            'nazwa' => 'Sprzęt Specjalistyczny i Dodatkowy (KPP/Zaawansowany)',
            'children' => [
                [
                    'id' => 'AUTOMATYCZNY_DEFIBRYLATOR_ZEWNETRZNY_AED',
                    'nazwa' => 'Automatyczny Defibrylator Zewnętrzny (AED)',
                    'children' => [
                        ['id' => 'AED_URZADZENIE', 'nazwa' => 'AED (urządzenie)'],
                        ['id' => 'ZESTAW_DO_AED', 'nazwa' => 'Zestaw do AED (nożyczki, maszynka, rękawiczki, chusteczki)'],
                    ],
                ],
                [
                    'id' => 'ZESTAWY_DO_OPARZEN',
                    'nazwa' => 'Zestawy do Oparzeń',
                    'children' => [
                        ['id' => 'HYDROZELE_NA_OPARZENIA', 'nazwa' => 'Hydrożele na oparzenia'],
                        ['id' => 'KOC_RATUNKOWY_TERMICZNY', 'nazwa' => 'Koc ratunkowy/termiczny (folia NRC)'],
                    ],
                ],
                [
                    'id' => 'APTECZKI_MEDYCZNE',
                    'nazwa' => 'Apteczki',
                    'children' => [
                        ['id' => 'APTECZKA_OSOBISTA_RATOWNIKA', 'nazwa' => 'Apteczka osobista ratownika'],
                        ['id' => 'APTECZKA_SAMOCHODOWA_PLECAK_MEDYCZNY', 'nazwa' => 'Apteczka samochodowa/plecak medyczny'],
                        ['id' => 'APTECZKA_DO_POJAZDOW', 'nazwa' => 'Apteczka do pojazdów'],
                    ],
                ],
                [
                    'id' => 'SPRZET_DLA_DZIECI_NIEMOWLAT',
                    'nazwa' => 'Sprzęt dla Dzieci/Niemowląt',
                    'children' => [
                        ['id' => 'ZESTAWY_UDROZNIANIA_PED_ODDECHOWYCH_PEDIATRYCZNE', 'nazwa' => 'Zestawy do udrażniania dróg oddechowych pediatryczne'],
                        ['id' => 'MASKI_DO_RESUSCYTACJI_PEDIATRYCZNE', 'nazwa' => 'Maski do resuscytacji pediatryczne'],
                        ['id' => 'KOLNIERZE_PEDIATRYCZNE', 'nazwa' => 'Kołnierze pediatryczne'],
                    ],
                ],
                ['id' => 'WORKI_NA_AMPUTOWANE_CZESCI_I_ZMARLYCH', 'nazwa' => 'Worki na Amputowane Części/Worki na Zmarłych'],
            ],
        ],
    ],
];