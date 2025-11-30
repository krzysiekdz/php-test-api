<?php

namespace App\Service\SprzetKategorie2;

class KatPojazdy {}

return [
    'id' => 'POJAZDY',
    'nazwa' => 'Pojazdy i Sprzęt Transportowy',
    'children' => [
        [
            'id' => 'POJ_GASNICZE',
            'nazwa' => 'Pojazdy Gaśnicze',
            'children' => [
                ['id' => 'GCBA', 'nazwa' => 'GCBA - ciężki samochód'],
                ['id' => 'GBA', 'nazwa' => 'GBA - średni samochód'],
                ['id' => 'GBM', 'nazwa' => 'GBM - lekki samochód'],
                ['id' => 'SLRT', 'nazwa' => 'SLRt - ratownicze techniczne'],
                ['id' => 'SLOP', 'nazwa' => 'SLOp - operacyjne'],
                ['id' => 'SAMOCHOD_DRABINA_POZARNICZA', 'nazwa' => 'Samochód drabina pożarnicza'],
                ['id' => 'PODNOSNIK_HYDRAULICZNY_POZARNICZY', 'nazwa' => 'Podnośnik hydrauliczny pożarniczy'],
            ],
        ],
        [
            'id' => 'POJ_SPECJALNE',
            'nazwa' => 'Pojazdy specjalne',
            'children' => [
                ['id' => 'PODEST_RUCHOMY_POZARNICZY', 'nazwa' => 'Podest ruchomy pożarniczy'],
            ],
        ],
        [
            'id' => 'POJ_SPECJALISTYCZNE',
            'nazwa' => 'Pojazdy Specjalistyczne',
            'children' => [
                ['id' => 'SPEC_WODNE', 'nazwa' => 'Ratownictwo wodne'],
                ['id' => 'SPEC_CHEM', 'nazwa' => 'Ratownictwo chemiczne'],
                ['id' => 'SPEC_DOWODZENIE', 'nazwa' => 'Dowodzenia i łączności'],
            ],
        ],
        [
            'id' => 'PRZYCZEPY_I_PLATFORMY',
            'nazwa' => 'Przyczepy i Platformy',
            'children' => [
                ['id' => 'PRZYCZ_TRANSPORT', 'nazwa' => 'Transportowe'],
                ['id' => 'PRZYCZ_LODZ', 'nazwa' => 'Podłodziowe'],
                ['id' => 'PRZYCZ_OSWIETLENIE', 'nazwa' => 'Z masztami'],
                ['id' => 'PLATFORMY_LAWETOWE', 'nazwa' => 'Lawetowe'],
            ],
        ],
        [
            'id' => 'LODZIE_I_PONTONY',
            'nazwa' => 'Łodzie i Pontony',
            'children' => [
                ['id' => 'LODZIE_ALU', 'nazwa' => 'Łodzie aluminiowe'],
                ['id' => 'PONTONY', 'nazwa' => 'Pontony ratownicze'],
                ['id' => 'LODZIE_MOTOROWE', 'nazwa' => 'Łodzie motorowe'],
                ['id' => 'SKUTERY_WODNE', 'nazwa' => 'Skutery ratownicze'],
            ],
        ],
         [
            'id' => 'POJ_SPECJALISTYCZNE',
            'nazwa' => 'Pojazd zaopatrzeniowy',
            'children' => [
                ['id' => 'POJ_SPECJALISTYCZNE_MIEJSKI', 'nazwa' => 'Pojazd zaopatrzeniowy miejski'],
                ['id' => 'POJ_SPECJALISTYCZNE_UTERENOWIONY', 'nazwa' => 'Pojazd zaopatrzeniowy uterenowiony'],
                ['id' => 'POJ_SPECJALISTYCZNE_TERENOWY', 'nazwa' => 'Pojazd zaopatrzeniowy terenowy'],
            ],
        ],
    ],
];
