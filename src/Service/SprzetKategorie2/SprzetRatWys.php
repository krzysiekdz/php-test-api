<?php

namespace App\Service\SprzetKategorie2;

class SprzetRatWys {}

return [
    'id' => 'SPRZET_DO_RATOWNICTWA_WYSOKOSCIOWEGO',
            'nazwa' => 'Sprzęt do Ratownictwa Wysokościowego',
            'children' => [
                [
                    'id' => 'SPRZET_LINOWY_I_BLOCZKOWY',
                    'nazwa' => 'Sprzęt Linowy i Bloczkowy',
                    'children' => [
                        [
                            'id' => 'LINY_WYSOKOSCIOWE',
                            'nazwa' => 'Liny',
                            'children' => [
                                ['id' => 'LINY_STATYCZNE', 'nazwa' => 'Liny statyczne'],
                                ['id' => 'LINY_DYNAMICZNE', 'nazwa' => 'Liny dynamiczne'],
                                ['id' => 'LINY_POMOCNICZE', 'nazwa' => 'Liny pomocnicze/takielunkowe'],
                                ['id' => 'WORKI_NA_LINY', 'nazwa' => 'Worki na liny'],
                            ],
                        ],
                        [
                            'id' => 'BLOCZKI_I_SYSTEMY_BLOCZKOWE',
                            'nazwa' => 'Bloczki i Systemy Bloczkowe',
                            'children' => [
                                ['id' => 'BLOCZKI_POJEDYNCZE', 'nazwa' => 'Bloczki pojedyncze'],
                                ['id' => 'BLOCZKI_PODWOJNE', 'nazwa' => 'Bloczki podwójne'],
                                ['id' => 'BLOCZKI_REWYNDUJACE', 'nazwa' => 'Bloczki rewyndujące'],
                                ['id' => 'BLOCZKI_ROLKOWE', 'nazwa' => 'Bloczki rolkowe'],
                            ],
                        ],
                        [
                            'id' => 'PRZYRZADY_ZACISKOWE',
                            'nazwa' => 'Przyrządy Zaciskowe',
                            'children' => [
                                ['id' => 'PRZYRZADY_SAMOZACISKOWE', 'nazwa' => 'Przyrządy samozaciskowe'],
                                ['id' => 'BLOCZKI_Z_BLOKADA', 'nazwa' => 'Bloczki z blokadą'],
                            ],
                        ],
                        [
                            'id' => 'PRZYRZADY_ZJAZDOWE_ASEKURACYJNE',
                            'nazwa' => 'Przyrządy Zjazdowe/Asekuracyjne',
                            'children' => [
                                ['id' => 'PRZYRZADY_ZJAZDOWE', 'nazwa' => 'Przyrządy zjazdowe'],
                                ['id' => 'PRZYRZADY_ASEKURACYJNE', 'nazwa' => 'Przyrządy asekuracyjne'],
                                ['id' => 'ROLKI_DO_ZJAZDU_PO_LINIE', 'nazwa' => 'Rolki do zjazdu po linie'],
                            ],
                        ],
                    ],
                ],
                [
                    'id' => 'KARABINCZYKI_I_LACZNIKI',
                    'nazwa' => 'Karabińczyki i Łączniki',
                    'children' => [
                        ['id' => 'KARABINCZYKI_ZAKRECANE', 'nazwa' => 'Karabińczyki zakręcane'],
                        ['id' => 'KARABINCZYKI_AUTOMATYCZNE', 'nazwa' => 'Karabińczyki automatyczne'],
                        ['id' => 'KRETNIKI', 'nazwa' => 'Krętliki'],
                        ['id' => 'LACZNIKI_POLKOLISTE', 'nazwa' => 'Łączniki półkoliste (maillony)'],
                    ],
                ],
                [
                    'id' => 'UPRZEZE_I_SZELKI_BEZPIECZENSTWA',
                    'nazwa' => 'Uprzęże i Szelki Bezpieczeństwa',
                    'children' => [
                        ['id' => 'UPRZEZE_BIODROWE', 'nazwa' => 'Uprzęże biodrowe'],
                        ['id' => 'SZELKI_BEZPIECZENSTWA', 'nazwa' => 'Szelki bezpieczeństwa'],
                        ['id' => 'UPRZEZE_PIERSIOWE', 'nazwa' => 'Uprzęże piersiowe'],
                    ],
                ],
                [
                    'id' => 'SPRZET_KOTWICZACY_I_ZABEZPIECZAJACY',
                    'nazwa' => 'Sprzęt Kotwiczący i Zabezpieczający',
                    'children' => [
                        ['id' => 'PUNKTY_KOTWICZACE', 'nazwa' => 'Punkty kotwiczące'],
                        ['id' => 'STATYWY_RATOWNICZE', 'nazwa' => 'Statywy ratownicze'],
                        ['id' => 'DRABINY_WYSOKOSCIOWE', 'nazwa' => 'Drabiny'],
                        ['id' => 'KOTWY_HAKI', 'nazwa' => 'Kotwy/Haki'],
                    ],
                ],
                [
                    'id' => 'SPRZET_DO_TRANSPORTU_POSZKODOWANYCH_WYSOKOSCIOWY',
                    'nazwa' => 'Sprzęt do Transportu Poszkodowanych',
                    'children' => [
                        ['id' => 'NOSZE_WYSOKOSCIOWE', 'nazwa' => 'Nosze ratownicze'],
                        ['id' => 'WORKI_TRANSPORTOWE_SPRZETOWE', 'nazwa' => 'Worki transportowe (do sprzętu)'],
                        ['id' => 'PLACHTY_EWAKUACYJNE_WYSOKOSCIOWE', 'nazwa' => 'Płachty ewakuacyjne'],
                    ],
                ],
                [
                    'id' => 'INNY_SPRZET_WYSOKOSCIOWY',
                    'nazwa' => 'Inny Sprzęt Wysokościowy',
                    'children' => [
                        ['id' => 'OCHRANIACZE_NA_LINY', 'nazwa' => 'Ochraniacze na liny'],
                        ['id' => 'NOZE_RATOWNICZE', 'nazwa' => 'Noże ratownicze'],
                        ['id' => 'ZESTAWY_DO_EWAKUACJI_INDYWIDUALNEJ', 'nazwa' => 'Zestawy do ewakuacji indywidualnej'],
                        ['id' => 'KASKI_RATOWNICZE_WYSOKOSCIOWE', 'nazwa' => 'Kask ratowniczy'],
                    ],
                ],
            ],
];