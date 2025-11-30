<?php

namespace App\Service\SprzetKategorie2;

class SprzetOswietl {}

return [
    'id' => 'SPRZET_OSWIETLENIOWY_I_ZABEZPIECZAJACY',
    'nazwa' => 'Sprzęt Oświetleniowy i Zabezpieczający Teren',
    'children' => [
        [
            'id' => 'OSW_NASWIETLACZE',
            'nazwa' => 'Najaśnice',
            'children' => [
                ['id' => 'OSW_LED', 'nazwa' => 'Najaśnice LED'],
                ['id' => 'OSW_HALOGENY', 'nazwa' => 'Halogeny przenośne'],
                ['id' => 'OSW_AKU', 'nazwa' => 'Najaśnice akumulatorowe'],
                ['id' => 'OSW_REFLEKTORY', 'nazwa' => 'Reflektory kierunkowe'],
                ['id' => 'OSW_COB', 'nazwa' => 'Lampy LED COB'],
            ],
        ],
        [
            'id' => 'OSW_MASZTY',
            'nazwa' => 'Maszty oświetleniowe',
            'children' => [
                ['id' => 'MASZT_PNEUMATYCZNY', 'nazwa' => 'Maszty pneumatyczne'],
                ['id' => 'MASZT_TELESKOPOWY', 'nazwa' => 'Maszty teleskopowe'],
                ['id' => 'MASZT_AGREGAT', 'nazwa' => 'Maszty z agregatem'],
                ['id' => 'MASZT_STATYW', 'nazwa' => 'Zestawy na statywie'],
            ],
        ],
        [
            'id' => 'OSW_LATARKI',
            'nazwa' => 'Latarki osobiste',
            'children' => [
                ['id' => 'LATARKA_HELMOWA', 'nazwa' => 'Latarki hełmowe'],
                ['id' => 'LATARKA_RECZNA', 'nazwa' => 'Latarki ręczne'],
                ['id' => 'LATARKA_CZOLOWA', 'nazwa' => 'Latarki czołowe'],
                ['id' => 'LATARKA_PRZESZUKIWANIA', 'nazwa' => 'Latarki do przeszukiwań'],
            ],
        ],
        [
            'id' => 'OSW_OSTRZEGAWCZE',
            'nazwa' => 'Oświetlenie ostrzegawcze',
            'children' => [
                ['id' => 'OSTRZ_LAMPY', 'nazwa' => 'Lampy ewakuacyjne'],
                ['id' => 'OSTRZ_FLARY', 'nazwa' => 'Flary LED'],
                ['id' => 'OSTRZ_OSTRZEGAWCZE', 'nazwa' => 'Światła ostrzegawcze'],
                ['id' => 'OSTRZ_STREFOWE', 'nazwa' => 'Oświetlenie strefowe'],
            ],
        ],
        [
            'id' => 'OSW_ZASILANIE',
            'nazwa' => 'Zasilanie',
            'children' => [
                ['id' => 'ZAS_AGREGATY', 'nazwa' => 'Agregaty prądotwórcze', 'children' => [
                    ['id' => 'ZAS_AGREGATY_JEDNOFAZ', 'nazwa' => 'Agregaty jednofazowe'],
                    ['id' => 'ZAS_AGREGATY_TROJFAZ', 'nazwa' => 'Agregaty trójfazowe'],
                ]],
                ['id' => 'ZAS_ROZDZIELNIE', 'nazwa' => 'Rozdzielnie prądu'],
                ['id' => 'ZAS_PRZEDLUZACZE', 'nazwa' => 'Przedłużacze bębnowe'],
                ['id' => 'ZAS_PRZEWODY', 'nazwa' => 'Przewody zasilające'],
                ['id' => 'ZAS_AKU', 'nazwa' => 'Akumulatory i powerbanki'],
            ],
        ],
        [
            'id' => 'OSW_ZABEZPIECZENIE',
            'nazwa' => 'Zabezpieczenie terenu',
            'children' => [
                ['id' => 'ZAB_TASMY', 'nazwa' => 'Taśmy ostrzegawcze'],
                ['id' => 'ZAB_PACHOLKI', 'nazwa' => 'Pachołki drogowe'],
                ['id' => 'ZAB_POTYKACZE', 'nazwa' => 'Potykacze ostrzegawcze'],
                ['id' => 'ZAB_PARAWANY', 'nazwa' => 'Parawany ochronne'],
                ['id' => 'ZAB_BARIERY', 'nazwa' => 'Bariery rozwijane'],
            ],
        ],
        // [
        //     'id' => 'OSW_ZNAKOWANIE',
        //     'nazwa' => 'Znakowanie',
        //     'children' => [
        //         ['id' => 'ZNAK_TABLICE', 'nazwa' => 'Tablice informacyjne'],
        //         ['id' => 'ZNAK_FLAGI', 'nazwa' => 'Flagi sygnalizacyjne'],
        //         ['id' => 'ZNAK_LAMPY', 'nazwa' => 'Lampy kierunkowe'],
        //         ['id' => 'ZNAK_FLUO', 'nazwa' => 'Oznaczenia fluorescencyjne'],
        //     ],
        // ],
    ],
];
