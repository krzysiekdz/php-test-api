<?php
namespace App\Service\SprzetKategorie2;

class Umundurowanie {}

/*

umundurowanie i odzież

    ubrania specjalne 
        ubranie specjalne nomex 
            nomex dwuczęsciowy piaskowy
            nomex dwuczęsciowy ciemny
            nomex trzyczęsciowy piaskowy
            nomex trzyczęsciowy ciemny

    ubrania specjalistyczne i kombinezony
        kombinezon ratownictwa wysokościowego
        kombinezon gazoszczelny
        kombinezon poszukiwawczo ratowniczy
        kombinezon na szerszenie
        ubranie ochronne żaroodporne lekkie
        ubranie ochronne żaroodporne średnie 
        ubranie ochronne żaroodporne ciężkie
        
    ubrania koszarowe
        bluza koszarowa piaskowa 
        bluza koszarowa ciemna  
        spodnie koszarowe piaskowe      
        spodnie koszarowe ciemne 
        czapka koszarowa piaskowa       
        czapka koszarowa ciemna       
        kamizelka koszarowa piaskowa       
        kamizelka koszarowa ciemna       
        

    mundury wyjsciowe i dodatki
        gabardyna damska
        gabardyna męska
        koszula wyjsciowa
        kurtka strażacka wyjsciowa 
        sweter służbowy
        bluza służbowa
        czapka rogatywka
        melonik damski
        rekawiczki wyjsciowe letnie 
        rekawiczki wyjsciowe zimowe 
        dodatki 
            sznur galowy 
            dystynkcja 
            pagony
            sznur do koszuli letniej
            pagony do koszuli letniej 
            krawat
            przypinka do krawatu
            imiennik
        buty wyjsciowe damskie 
        buty wyjsciowe meskie 

    ubrania sportowe i pozostałe
        koszulka polo 
        koszulka sportowa 
        odzież podbarierowa 
        odzież termoaktywna
        skarpetki  

*/

return [
    'id' => 'UMUNDUROWANIE_I_ODZIEZ',
    'nazwa' => 'Umundurowanie i odzież',
    'children' => [
        [
            'id' => 'UBRANIA_SPECJALNE',
            'nazwa' => 'Ubrania specjalne',
            'children' => [
                [
                    'id' => 'UBRANIE_SPECJALNE_NOMEX',
                    'nazwa' => 'Ubranie specjalne nomex',
                    'children' => [
                        ['id' => 'NOMEX_DWUCZESCIOWY_PIASKOWY', 'nazwa' => 'Nomex dwuczęściowy piaskowy'],
                        ['id' => 'NOMEX_DWUCZESCIOWY_CIEMNY', 'nazwa' => 'Nomex dwuczęściowy ciemny'],
                        ['id' => 'NOMEX_TRZYCZESCIOWY_PIASKOWY', 'nazwa' => 'Nomex trzyczęściowy piaskowy'],
                        ['id' => 'NOMEX_TRZYCZESCIOWY_CIEMNY', 'nazwa' => 'Nomex trzyczęściowy ciemny'],
                    ],
                ],
            ],
        ],
        [
            'id' => 'UBRANIA_SPECJALISTYCZNE_I_KOMBINEZONY',
            'nazwa' => 'Ubrania specjalistyczne i kombinezony',
            'children' => [
                ['id' => 'KOMBINEZON_RATOWNICTWA_WYSOKOSCIOWEGO', 'nazwa' => 'Kombinezon ratownictwa wysokościowego'],
                ['id' => 'KOMBINEZON_GAZOSZCZELNY', 'nazwa' => 'Kombinezon gazoszczelny'],
                ['id' => 'KOMBINEZON_POSZUKIWAWCZO_RATOWNICZY', 'nazwa' => 'Kombinezon poszukiwawczo ratowniczy'],
                ['id' => 'KOMBINEZON_NA_SZERSZENIE', 'nazwa' => 'Kombinezon na szerszenie'],
                ['id' => 'UBRANIE_OCHRONNE_ZAROODPORNE_LEKKIE', 'nazwa' => 'Ubranie ochronne żaroodporne lekkie'],
                ['id' => 'UBRANIE_OCHRONNE_ZAROODPORNE_SREDNIE', 'nazwa' => 'Ubranie ochronne żaroodporne średnie'],
                ['id' => 'UBRANIE_OCHRONNE_ZAROODPORNE_CIEZKIE', 'nazwa' => 'Ubranie ochronne żaroodporne ciężkie'],
            ],
        ],
        [
            'id' => 'UBRANIA_KOSZAROWE',
            'nazwa' => 'Ubrania koszarowe',
            'children' => [
                ['id' => 'BLUZA_KOSZAROWA_PIASKOWA', 'nazwa' => 'Bluza koszarowa piaskowa'],
                ['id' => 'BLUZA_KOSZAROWA_CIEMNA', 'nazwa' => 'Bluza koszarowa ciemna'],
                ['id' => 'SPODNIE_KOSZAROWE_PIASKOWE', 'nazwa' => 'Spodnie koszarowe piaskowe'],
                ['id' => 'SPODNIE_KOSZAROWE_CIEMNE', 'nazwa' => 'Spodnie koszarowe ciemne'],
                ['id' => 'CZAPKA_KOSZAROWA_PIASKOWA', 'nazwa' => 'Czapka koszarowa piaskowa'],
                ['id' => 'CZAPKA_KOSZAROWA_CIEMNA', 'nazwa' => 'Czapka koszarowa ciemna'],
                ['id' => 'KAMIZELKA_KOSZAROWA_PIASKOWA', 'nazwa' => 'Kamizelka koszarowa piaskowa'],
                ['id' => 'KAMIZELKA_KOSZAROWA_CIEMNA', 'nazwa' => 'Kamizelka koszarowa ciemna'],
            ],
        ],
        [
            'id' => 'MUNDURY_WYJSCIOWE_I_DODATKI',
            'nazwa' => 'Mundury wyjściowe i dodatki',
            'children' => [
                ['id' => 'GABARDYNA_DAMSKA', 'nazwa' => 'Gabardyna damska'],
                ['id' => 'GABARDYNA_MESKA', 'nazwa' => 'Gabardyna męska'],
                ['id' => 'KOSZULA_WYJSCIOWA', 'nazwa' => 'Koszula wyjściowa'],
                ['id' => 'KURTKA_STRAZACKA_WYJSCIOWA', 'nazwa' => 'Kurtka strażacka wyjściowa'],
                ['id' => 'SWETER_SLUZBOWY', 'nazwa' => 'Sweter służbowy'],
                ['id' => 'BLUZA_SLUZBOWA', 'nazwa' => 'Bluza służbowa'],
                ['id' => 'CZAPKA_ROGATYWKA', 'nazwa' => 'Czapka rogatywka'],
                ['id' => 'MELONIK_DAMSKI', 'nazwa' => 'Melonik damski'],
                ['id' => 'REKAWICZKI_WYJSCIOWE_LETNIE', 'nazwa' => 'Rękawiczki wyjściowe letnie'],
                ['id' => 'REKAWICZKI_WYJSCIOWE_ZIMOWE', 'nazwa' => 'Rękawiczki wyjściowe zimowe'],
                [
                    'id' => 'DODATKI_DO_MUNDURU',
                    'nazwa' => 'Dodatki',
                    'children' => [
                        ['id' => 'SZNUR_GALOWY', 'nazwa' => 'Sznur galowy'],
                        ['id' => 'DYSTYNKCJA', 'nazwa' => 'Dystynkcja'],
                        ['id' => 'PAGONY', 'nazwa' => 'Pagony'],
                        ['id' => 'SZNUR_DO_KOSZULI_LETNIEJ', 'nazwa' => 'Sznur do koszuli letniej'],
                        ['id' => 'PAGONY_DO_KOSZULI_LETNIEJ', 'nazwa' => 'Pagony do koszuli letniej'],
                        ['id' => 'KRAWAT', 'nazwa' => 'Krawat'],
                        ['id' => 'PRZYPINKA_DO_KRAWATU', 'nazwa' => 'Przypinka do krawatu'],
                        ['id' => 'IMIENNIK', 'nazwa' => 'Imiennik'],
                    ],
                ],
                ['id' => 'BUTY_WYJSCIOWE_DAMSKIE', 'nazwa' => 'Buty wyjściowe damskie'],
                ['id' => 'BUTY_WYJSCIOWE_MESKIE', 'nazwa' => 'Buty wyjściowe męskie'],
            ],
        ],
        [
            'id' => 'UBRANIA_SPORTOWE_I_POZOSTALE',
            'nazwa' => 'Ubrania sportowe i pozostałe',
            'children' => [
                ['id' => 'KOSZULKA_POLO', 'nazwa' => 'Koszulka polo'],
                ['id' => 'KOSZULKA_SPORTOWA', 'nazwa' => 'Koszulka sportowa'],
                ['id' => 'ODZIEZ_PODBARIEROWA', 'nazwa' => 'Odzież podbarierowa'],
                ['id' => 'ODZIEZ_TERMOAKTYWNA', 'nazwa' => 'Odzież termoaktywna'],
                ['id' => 'SKARPETKI', 'nazwa' => 'Skarpetki'],
            ],
        ],
        [
            'id' => 'REKAWICE',
            'nazwa' => 'Rękawice',
            'children' => [
                ['id' => 'REKAWICE_BOJOWE', 'nazwa' => 'Rękawice Bojowe'],
                ['id' => 'REKAWICE_TECHNICZNE', 'nazwa' => 'Rękawice Techniczne'],
                ['id' => 'REKAWICE_CHEMICZNE', 'nazwa' => 'Rękawice Chemiczne'],
            ],
        ],
        [
            'id' => 'OBUWIE',
            'nazwa' => 'Obuwie',
            'children' => [
                ['id' => 'BUTY_BOJOWE', 'nazwa' => 'Buty Bojowe'],
                ['id' => 'BUTY_RATOWNICTWO_WODNE', 'nazwa' => 'Buty do Ratownictwa Wodnego'],
                ['id' => 'KALOSZE', 'nazwa' => 'Kalosze'],
                ['id' => 'BUTY_ROBOCZE', 'nazwa' => 'Buty Robocze'],
                ['id' => 'BUTY_KOSZAROWE', 'nazwa' => 'Buty koszarowe'],
            ],
        ],
        [
            'id' => 'HELMY',
            'nazwa' => 'Hełmy',
            'children' => [
                ['id' => 'HELMY_STRAZACKIE', 'nazwa' => 'Hełm Strażacki'],
                ['id' => 'HELMY_RATOWNICTWO_TECHNICZNE', 'nazwa' => 'Hełm do Ratownictwa Technicznego'],
                ['id' => 'HELMY_RATOWNICTWO_WODNE', 'nazwa' => 'Hełm do Ratownictwa Wodnego'],
                [
                    'id' => 'AKCESORIA_DO_HELMOW',
                    'nazwa' => 'Akcesoria do hełmów',
                    'children' => [
                        ['id' => 'OKULARY_OCHRONNE', 'nazwa' => 'Okulary Ochronne'],
                        ['id' => 'GOGLE_OCHRONNE', 'nazwa' => 'Gogle Ochronne'],
                    ],
                ],
            ],
        ],
    ],
];
