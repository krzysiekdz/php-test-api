<?php

namespace App\Service\SprzetKategorie2;

class MaterialyEkspl {}

return [
    'id' => 'MATERIALY_EKSPL',
    'nazwa' => 'Materiały Eksploatacyjne',
    'children' => [
        [
            'id' => 'PALIWA_PLYNY',
            'nazwa' => 'Paliwa i Płyny',
            'children' => [
                ['id' => 'BENZYNA', 'nazwa' => 'Benzyna (Pb95, Pb98)'],
                ['id' => 'OLEJ_NAPEDOWY', 'nazwa' => 'Olej napędowy'],
                ['id' => 'OLEJE_SILNIKOWE', 'nazwa' => 'Oleje silnikowe i hydrauliczne'],
                ['id' => 'PLYNY_CHLODNICZE', 'nazwa' => 'Płyny chłodnicze'],
                ['id' => 'PLYNY_HAMULCOWE', 'nazwa' => 'Płyny hamulcowe'],
                ['id' => 'PLYNY_SPRYSKIWACZY', 'nazwa' => 'Płyn do spryskiwaczy'],
                ['id' => 'ADBLUE', 'nazwa' => 'AdBlue'],
            ],
        ],
        [
            'id' => 'SRODKI_CZYSTOSCI',
            'nazwa' => 'Środki Czystości',
            'children' => [
                ['id' => 'DEZYNFEKCJA', 'nazwa' => 'Środki do dezynfekcji'],
                ['id' => 'MYCIE_POJAZDOW', 'nazwa' => 'Środki do mycia pojazdów'],
                ['id' => 'CZYSZCZENIE_ODO', 'nazwa' => 'Środki do czyszczenia ODO'],
                ['id' => 'MYDLA_HIGIENA', 'nazwa' => 'Mydła i środki higieny'],
                ['id' => 'REKAWICZKI_PAPIER', 'nazwa' => 'Ręczniki papierowe i ściereczki'],
            ],
        ],
        [
            'id' => 'BATERIE_AKU',
            'nazwa' => 'Baterie i Akumulatory',
            'children' => [
                ['id' => 'BATERIE_STANDARD', 'nazwa' => 'Baterie AA, AAA, 9V itp.'],
                ['id' => 'AKUMULATORY_SPRZET', 'nazwa' => 'Akumulatory do sprzętu'],
                ['id' => 'POWERBANKI', 'nazwa' => 'Powerbanki'],
                ['id' => 'LADOWARKI', 'nazwa' => 'Ładowarki i adaptery'],
            ],
        ],
        [
            'id' => 'MATERIAŁY_MEDYCZNE',
            'nazwa' => 'Materiały Medyczne',
            'children' => [
                ['id' => 'REKAWICZKI_NITRYLOWE', 'nazwa' => 'Rękawiczki nitrylowe'],
                ['id' => 'MASKI_CHIRURGICZNE', 'nazwa' => 'Maski chirurgiczne'],
                ['id' => 'STRZYKAWKI_IGLY', 'nazwa' => 'Strzykawki, igły, gaziki'],
                ['id' => 'WORKI_MEDYCZNE', 'nazwa' => 'Worki na odpady medyczne'],
                ['id' => 'MATERIAŁY_OPATRUNKOWE', 'nazwa' => 'Gazy, bandaże, opaski'],
            ],
        ],
        [
            'id' => 'SRODKI_GASNICZE',
            'nazwa' => 'Środki Gaśnicze',
            'children' => [
                ['id' => 'PROSZKI_GASNICZE', 'nazwa' => 'Proszki gaśnicze'],
                ['id' => 'PIANY_GASNICZE', 'nazwa' => 'Piany lekkie i ciężkie'],
                ['id' => 'CO2', 'nazwa' => 'Dwutlenek węgla (CO₂)'],
                ['id' => 'NABOJNIKI', 'nazwa' => 'Nabojniki do gaśnic'],
                ['id' => 'GASNIKI_LITOWE', 'nazwa' => 'Płyny do akumulatorów Li-Ion'],
            ],
        ],
        [
            'id' => 'SYGNALIZACJA',
            'nazwa' => 'Sygnalizacja i Oznaczenia',
            'children' => [
                ['id' => 'TASMY_OSTRZEG', 'nazwa' => 'Taśmy ostrzegawcze'],
                ['id' => 'SPRAYE_ZNAK', 'nazwa' => 'Spraye znakujące'],
                ['id' => 'ZNAKI_FLUO', 'nazwa' => 'Znaczniki fluorescencyjne'],
                ['id' => 'WKLADY_RACE', 'nazwa' => 'Wkłady do rac i flar'],
            ],
        ],
        [
            'id' => 'KONSERWACJA_CZESCI',
            'nazwa' => 'Części i Konserwacja',
            'children' => [
                ['id' => 'FILTRY', 'nazwa' => 'Filtry powietrza, oleju, paliwa'],
                ['id' => 'SWIECE', 'nazwa' => 'Świece zapłonowe'],
                ['id' => 'USZCZELKI', 'nazwa' => 'Uszczelki i opaski'],
                ['id' => 'SMARY_TECHNICZNE', 'nazwa' => 'Smary techniczne i silikonowe'],
                ['id' => 'KONSERWACJA_SPRZETU', 'nazwa' => 'Środki do konserwacji sprzętu'],
            ],
        ],
    ],
];
