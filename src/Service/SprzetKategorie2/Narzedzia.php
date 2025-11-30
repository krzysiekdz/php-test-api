<?php

namespace App\Service\SprzetKategorie2;

class Narzedzia {}

return [
    'id' => 'NARZEDZIA',
    'nazwa' => 'Narzędzia Ręczne i Elektronarzędzia',
    'children' => [
        [
            'id' => 'NARZEDZIA_RECZNE',
            'nazwa' => 'Narzędzia Ręczne',
            'children' => [
                ['id' => 'MLotki', 'nazwa' => 'Młotki'],
                ['id' => 'KLUCZE', 'nazwa' => 'Klucze'],
                ['id' => 'SRUBOKRETY', 'nazwa' => 'Śrubokręty'],
                ['id' => 'SZCZYPCE', 'nazwa' => 'Szczypce i kombinerki'],
                ['id' => 'NOZYCE_RECZNE', 'nazwa' => 'Nożyce ręczne'],
                ['id' => 'WRETAKI_INBUSY', 'nazwa' => 'Wkrętaki i imbusy'],
                ['id' => 'MIARY_POZIOMICE', 'nazwa' => 'Miary i poziomice'],
            ],
        ],
        [
            'id' => 'NARZEDZIA_BURZACE',
            'nazwa' => 'Narzędzia Rozbijające',
            'children' => [
                ['id' => 'TOPORY', 'nazwa' => 'Topory'],
                ['id' => 'HAKI', 'nazwa' => 'Haki'],
                ['id' => 'LOMY', 'nazwa' => 'Łomy'],
                ['id' => 'SIEKIERY', 'nazwa' => 'Siekiery'],
                ['id' => 'MLoty_UDAROWE', 'nazwa' => 'Młoty udarowe'],
                ['id' => 'KLINY', 'nazwa' => 'Kliny i przebijaki'],
            ],
        ],
        [
            'id' => 'NARZEDZIA_TNACE',
            'nazwa' => 'Narzędzia Tnące',
            'children' => [
                ['id' => 'PILY_RECZNE', 'nazwa' => 'Piły ręczne'],
                ['id' => 'NOZE_TECHNICZNE', 'nazwa' => 'Noże techniczne'],
                ['id' => 'PRZECINAKI', 'nazwa' => 'Przecinaki do lin'],
                ['id' => 'PILNIKI', 'nazwa' => 'Pilniki i brzeszczoty'],
            ],
        ],
        [
            'id' => 'ELEKTRONARZEDZIA',
            'nazwa' => 'Elektronarzędzia',
            'children' => [
                ['id' => 'WIERTARKI', 'nazwa' => 'Wiertarki i młoty udarowe'],
                ['id' => 'SZLIFIERKI', 'nazwa' => 'Szlifierki kątowe'],
                ['id' => 'PILY_ELEKTRYCZNE', 'nazwa' => 'Piły elektryczne'],
                ['id' => 'WYRZYNARKI', 'nazwa' => 'Wyrzynarki i frezarki'],
                ['id' => 'WKRETARKI', 'nazwa' => 'Wkrętarki'],
                ['id' => 'MULTITOOL', 'nazwa' => 'Multinarzędzia'],
                ['id' => 'ODKURZACZE', 'nazwa' => 'Odkurzacze przemysłowe'],
            ],
        ],
        [
            'id' => 'NARZEDZIA_HYDRO',
            'nazwa' => 'Hydrauliczne i Pneumatyczne',
            'children' => [
                ['id' => 'POMPY_RECZNE', 'nazwa' => 'Pompy ręczne'],
                ['id' => 'KLUCZE_UDAROWE', 'nazwa' => 'Klucze pneumatyczne'],
                ['id' => 'PRZEWODY_HYDRO', 'nazwa' => 'Przewody i złącza'],
                ['id' => 'ZESTAWY_ROZPIERAJACE', 'nazwa' => 'Zestawy rozpierające'],
                ['id' => 'WCIGARKI_RECZNE', 'nazwa' => 'Wciągarki ręczne'],
            ],
        ],
        [
            'id' => 'AKCESORIA_NARZEDZIA',
            'nazwa' => 'Akcesoria i Osprzęt',
            'children' => [
                ['id' => 'AKUMULATORY', 'nazwa' => 'Akumulatory i ładowarki'],
                ['id' => 'WALIZKI', 'nazwa' => 'Skrzynie narzędziowe'],
                ['id' => 'KONCOWKI', 'nazwa' => 'Końcówki i adaptery'],
                ['id' => 'IMADLA', 'nazwa' => 'Statywy i imadła'],
                ['id' => 'ZESTAWY_NAPRAWCZE', 'nazwa' => 'Zestawy naprawcze'],
                ['id' => 'POKROWCE', 'nazwa' => 'Pokrowce i osłony'],
            ],
        ],
    ],
];
