<?php

namespace App\Service\SprzetKategorie2;

//gpt

class SprzetMedyczny2 {}

return [
    'id' => 'SPRZET_MEDYCZNY',
    'nazwa' => 'Sprzęt Medyczny',
    'children' => [

        [
            'id' => 'TORBY_I_ZESTAWY',
            'nazwa' => 'Torby i zestawy medyczne',
            'children' => [
                ['id' => 'ZESTAW_PSP_R1', 'nazwa' => 'Zestaw PSP R1'],
                ['id' => 'ZESTAW_PSP_R0', 'nazwa' => 'Zestaw PSP R0'],
                ['id' => 'TORBA_URAZOWA', 'nazwa' => 'Torba urazowa'],
                ['id' => 'TORBA_PEDIATRYCZNA', 'nazwa' => 'Torba pediatryczna'],
                ['id' => 'TORBA_TLENOWA', 'nazwa' => 'Torba tlenowa'],
                ['id' => 'TORBA_RESUSCYTACYJNA', 'nazwa' => 'Torba resuscytacyjna'],
                ['id' => 'APTECZKI_PLECAKOWE', 'nazwa' => 'Apteczki plecakowe'],
                ['id' => 'MODUL_OPATRUNKOWY', 'nazwa' => 'Moduł opatrunkowy'],
                ['id' => 'MODUL_TLENOWY', 'nazwa' => 'Moduł tlenowy'],
                ['id' => 'MODUL_KARDIOLOGICZNY', 'nazwa' => 'Moduł kardiologiczny'],
                ['id' => 'MODUL_PEDIATRYCZNY', 'nazwa' => 'Moduł pediatryczny'],
                ['id' => 'MODUL_RKO', 'nazwa' => 'Moduł RKO'],
            ],
        ],

        [
            'id' => 'TLENOTERAPIA_I_WENTYLACJA',
            'nazwa' => 'Sprzęt do tlenoterapii i wentylacji',
            'children' => [
                ['id' => 'BUTLE_TLENOWE', 'nazwa' => 'Butle tlenowe'],
                ['id' => 'REDUKTORY_TLENOWE', 'nazwa' => 'Reduktory tlenowe'],
                ['id' => 'RESUSCYTATORY', 'nazwa' => 'Resuscytatory (Ambu)'],
                ['id' => 'MASKI_TWARZOWE', 'nazwa' => 'Maski twarzowe'],
                ['id' => 'MASKI_KIESZONKOWE', 'nazwa' => 'Maski kieszonkowe CPR'],
                ['id' => 'MASKI_Z_REZERWUAREM', 'nazwa' => 'Maski z rezerwuarem'],
                ['id' => 'MASKI_VENTURI', 'nazwa' => 'Maski Venturiego'],
                ['id' => 'KANIULE_DONOSOWE', 'nazwa' => 'Kaniule donosowe'],
            ],
        ],

        [
            'id' => 'UNIERUCHAMIANIE',
            'nazwa' => 'Sprzęt do unieruchamiania',
            'children' => [
                ['id' => 'DESKI_ORTOPEDYCZNE', 'nazwa' => 'Deski ortopedyczne'],
                ['id' => 'NOSZE_SKED', 'nazwa' => 'Nosze typu SKED'],
                ['id' => 'NOSZE_KOSZOWE', 'nazwa' => 'Nosze typu kosz'],
                ['id' => 'KOLNIERZE_ORTOPEDYCZNE', 'nazwa' => 'Kołnierze ortopedyczne'],
                ['id' => 'STABILIZATORY_GLOWY', 'nazwa' => 'Stabilizatory głowy'],
                ['id' => 'SZNY_KRAMERA', 'nazwa' => 'Szyny Kramera'],
                ['id' => 'SZNY_PROZIOWE', 'nazwa' => 'Szyny próżniowe'],
                ['id' => 'SAM_SPLINT', 'nazwa' => 'Opaski do unieruchamiania (SAM Splint)'],
            ],
        ],

        [
            'id' => 'OPATRUNKI_I_DEZYNFEKCJA',
            'nazwa' => 'Zabezpieczanie i opatrunki',
            'children' => [
                ['id' => 'OPATRUNKI_OSOBISTE', 'nazwa' => 'Opatrunki osobiste i IZAS'],
                ['id' => 'OPATRUNKI_HYDROZELOWE', 'nazwa' => 'Opatrunki hydrożelowe'],
                ['id' => 'OPATRUNKI_HEMOSTATYCZNE', 'nazwa' => 'Opatrunki hemostatyczne'],
                ['id' => 'GAZA_BANDAZE', 'nazwa' => 'Gaza, bandaże, kompresy'],
                ['id' => 'SRODKI_DEZYNFEKCJI', 'nazwa' => 'Środki do dezynfekcji'],
            ],
        ],

        [
            'id' => 'DIAGNOSTYKA_I_MONITORING',
            'nazwa' => 'Diagnostyka i monitorowanie',
            'children' => [
                ['id' => 'CISNIENIOMIERZE', 'nazwa' => 'Ciśnieniomierze'],
                ['id' => 'PULSOKSYMETRY', 'nazwa' => 'Pulsoksymetry'],
                ['id' => 'STETOSKOPY', 'nazwa' => 'Stetoskopy'],
                ['id' => 'TERMOMETRY', 'nazwa' => 'Termometry'],
                ['id' => 'GLUKOMETRY', 'nazwa' => 'Glukometry'],
                ['id' => 'AED', 'nazwa' => 'Defibrylatory AED'],
                ['id' => 'TRENATZERY_AED', 'nazwa' => 'Trenażery AED'],
                ['id' => 'KARDIOMONITORY', 'nazwa' => 'Kardiomonitory'],
            ],
        ],

        [
            'id' => 'ZABEZPIECZENIE_RAN_I_KRWOTOKOW',
            'nazwa' => 'Zabezpieczenie ran i krwotoków',
            'children' => [
                ['id' => 'OPASKI_UCISKOWE', 'nazwa' => 'Opaski uciskowe (CAT, SOFTT)'],
                ['id' => 'OPATRUNKI_OOKLUZYJNE', 'nazwa' => 'Opatrunki okluzyjne'],
                ['id' => 'PLASTRY_I_PASKI', 'nazwa' => 'Plastry i paski do zamykania ran'],
            ],
        ],

        [
            'id' => 'OCHRONA_OSOBISTA',
            'nazwa' => 'Zabezpieczenie medyczne ratownika',
            'children' => [
                ['id' => 'REKAWICZKI', 'nazwa' => 'Rękawiczki jednorazowe'],
                ['id' => 'MASECZKI_I_GOGLE', 'nazwa' => 'Maseczki i gogle'],
                ['id' => 'FARTUCHY_KOMBINEZONY', 'nazwa' => 'Fartuchy i kombinezony ochronne'],
                ['id' => 'ODPADY_MEDYCZNE', 'nazwa' => 'Pojemniki i worki na odpady medyczne'],
            ],
        ],

        [
            'id' => 'AKCESORIA_MEDYCZNE',
            'nazwa' => 'Inne wyposażenie medyczne',
            'children' => [
                ['id' => 'NOZYCZKI_I_PINCETY', 'nazwa' => 'Nożyczki, pincety, kleszczyki'],
                ['id' => 'LATARKI_DIAGNOSTYCZNE', 'nazwa' => 'Latarki diagnostyczne'],
                ['id' => 'ZESTAWY_INFUZYJNE', 'nazwa' => 'Zestawy infuzyjne'],
                ['id' => 'STRZYKAWKI_IGLY', 'nazwa' => 'Strzykawki i igły'],
                ['id' => 'FOLIE_TERMOIZOLACYJNE', 'nazwa' => 'Kocyki termiczne (folia NRC)'],
                ['id' => 'ZESTAWY_ODSYSANIA', 'nazwa' => 'Zestawy do odsysania'],
            ],
        ],
    ],
];
