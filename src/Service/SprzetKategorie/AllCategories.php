<?php 

namespace App\Service\SprzetKategorie;

class AllCategories {

    public static function getKategorie(): array {
        $c = new AllCategories();
        return [
            $c->buty,
            $c->armatura_wodno_pianowa,
            $c->motopompy,
            $c->weze,
            $c->ratownictwo_tech,
            $c->rekawice,
            $c->agregat_pradotworczy,
            $c->sprzent_spalinowy,
            $c->aparaty_powietrzne_i_akcesoria,
            $c->ubrania,
            $c->sprzet_gasniczy,
            $c->ratownictwo_medyczne,
            $c->ratownictwo_wodne,
            $c->ratownictwo_chemiczno_ekologiczne,
            $c->drabiny,
            $c->latarki,
            $c->radiotelefony,
            $c->pozostaly_sprzet,
            $c->podreczny_sprzet_strazaka,
            $c->wypozazenie_pojazu,
            $c->wyposarzenie_remizy,
            $c->sprzet_do_zawodow,
        ];
    }

    public $buty = [
        'id' => 'K_BUTY_STRAZACKIE',
        'nazwa' => 'Buty strażackie',
        'producent' => ['BOSP', 'FHR', 'HAIX', 'ROSENBAUER', 'SPARTAN', 'HERKULES', 'FALCON', 'PRIMUS', 'VM', 'WZ', 'KOMFORT', 'FIREMAN', 'WOJAS',],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Buty bojowe',
                'typ' => ['Skórzane', 'Gumowe', 'Specjalistyczne',],
            ],
            [
                'id' => '2', 
                'nazwa' => 'Buty wyjściowe',
            ],
            [
                'id' => '3', 
                'nazwa' => 'Buty koszarowe',
            ],
            [
                'id' => '4', 
                'nazwa' => 'Buty sportowe-lekkie',
            ],
            [
                'id' => '5', 
                'nazwa' => 'Akcesoria do butów',
            ],
        ]
    ];

    public $armatura_wodno_pianowa = [
        'id' => 'K_ARMATURA_WODNO_PIANOWA',
        'nazwa' => 'Armatura wodno pianowa',
        'producent' => ['Pohorje','AWG','Tipsa','SUPON','Rosenbauer','Delta Fire','Poka', 'Inna wpisz nazwę producenta'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Prądownica wodno-pianowa Turbomatic',
                'typ' => ['W-25', 'W-52','W-75'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ], [
                'id' => '1', 
                'nazwa' => 'Prądownica wodno-pianowa  Turbomaster',
                'typ' => ['W-25', 'W-52','W-75'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Prądownica wodna TURBO',
                'typ' => ['W-25', 'W-52','W-75'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Prądownica wodno-pianowa TURBOJET',
                'typ' => ['W-25', 'W-52'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],

            [
                'id' => '1', 
                'nazwa' => 'Kurtyna wodna z regulacją',
                'typ' => ['W-52','W-75'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Lanca gaśnicza',
                'typ' => ['1800 mm', '3000 mm'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Lanca gaśnicza z głowicą do ataku',
                'typ' => ['700-A/52,'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Łącznik kątowy',
                'typ' => ['W-52','W-75'],
                'podtyp' => ['Podtyp 1', 'a'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Prądownica mgłowa uniwersalna',
                'typ' => ['W-52','W-75'],
                'podtyp' => ['Podtyp 1', ''],
            ],

            [
                'id' => '1', 
                'nazwa' => 'Prądownica wodna hydrantowa',
                'typ' => ['W-52', ''],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Prądownica wodna uniwersalna',
                'typ' => ['W-25','W-52','W-75'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Nakładka pianowa',
                'typ' => ['W-52'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Pądownica pianowa',
                'typ' => ['PP-200', 'PP-400','PP-800','Ze zbiornikem SCOTTY','Do systemy CAFS (do piany sprężonej oraz proszku)','Prądownica pianowa COMBI 200','Prądownica pianowa COMBI 400'],
                'podtyp' => ['Bez zaworu W-52','Bez zaworu W-75', 'Z zaworem W-52','Z zaworem W-75'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Prądownica wysokociśnieniowa',
                'typ' => ['Szybkie natarcie', 'Typ 2'],
                'podtyp' => ['Z zaworem W-25', 'Z zaworem W-52'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Pokrywa nasady',
                'typ' => ['W-25','W-52','W-75','W-110'],
                'podtyp' => ['Podtyp 1', ''],
            ],

            [
                'id' => '1', 
                'nazwa' => 'Przełącznik',
                'typ' => ['110/75', '75/52','52/25'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Myjka do węży',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Klucz do łączników',
                'typ' => ['Aluminiowy', 'Metalowy'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Stojak hydrantowy',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Klucz do stojaka hydrantowego',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Rozdzielacz ',
                'typ' => ['Kulowy', 'Grzybkowy'],
                'podtyp' => ['75/52-75-52','52/25-52-25','110/2x75','75/2x52','52/2x25',''],
            ],

            
        [
            'id' => '1', 
            'nazwa' => 'Zbieracz',
            'typ' => ['Typ 1', 'Typ 2'],
            'podtyp' => ['Podtyp 1', ''],
        ], [
            'id' => '1', 
            'nazwa' => 'Zasysacz liniowy ',
            'typ' => [' Z-2', ' Z-4','Z-8'],
            'podtyp' => ['Podtyp 1', ''],
        ],
        [
            'id' => '1', 
            'nazwa' => 'Wytwornica pianowa   ',
            'typ' => ['WP-2/75', 'WP-4/75','Ze zbiornikiem PRO-PAK'],
            'podtyp' => ['zaworem', 'bez zaworu'],
        ],
        [
            'id' => '1', 
            'nazwa' => 'Generator piany lekkiej ',
            'typ' => ['GPL-350', 'Typ 2'],
            'podtyp' => ['Podtyp 1', ''],
        ],
        [
            'id' => '1', 
            'nazwa' => 'Smok ssawny',
            'typ' => ['W-52', 'W-75','W-110'],
            'podtyp' => ['Prosty', 'Skośny'],
        ],
        [
            'id' => '1', 
            'nazwa' => 'Pływak',
            'typ' => ['Typ 1', 'Typ 2'],
            'podtyp' => ['Podtyp 1', 'a'],
        ],


        [
            'id' => '1', 
            'nazwa' => 'Działko wodno-pianowe',
            'typ' => ['Typ 1', 'Typ 2'],
            'podtyp' => ['Podtyp 1', ''],
        ], 
        
       
        ],
    ];

    


    public $motopompy = [
        'id' => 'K_MOTOPOMPY_SP',
        'nazwa' => 'Motopompy spalinowe',
        'producent' => ['Honda', 'KOSHIN', 'PH Pavlis Hartman', 'STIHL'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Motopompa do chemikaliów',
            ],
            [
                'id' => '2', 
                'nazwa' => 'Motopompa do wody czystej',
            ],
            [
                'id' => '3', 
                'nazwa' => 'Motopompa półszlamowa',
            ],
            [
                'id' => '4', 
                'nazwa' => 'Motopompa szlamowa',
            ],
            [
                'id' => '5', 
                'nazwa' => 'Motopompa wysokociśnieniowa',
            ],
            [
                'id' => '6', 
                'nazwa' => 'Motopompa pływająca',
            ],
            [
                'id' => '7', 
                'nazwa' => 'Motopompa pożarnicza',
                'typ' => ['Polonia ', 'TOHATSU'],
                'podtyp' => ['VE1500 M16/8.', ' VC82ASE']
            ],
        ]
    ];
    

    public $weze = [
        'id' => 'K_WEZE_STRAZACKIE_I_AKCESORIA',
        'nazwa' => 'Węże strażackie i akcesoria',  // nazwa wysietlana
        'producent' => ['Bezalin', 'Gamrat', 'GIL', 'HV Grunwald', 'Kadimex', 'Mały strażak', 'MikoRescueTech', 'OSW Eschlbach'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Wąż pożarniczy tłoczny',
                'typ' => ['W25', 'W38', 'W42', 'W52', 'W75', 'W110',],
                'podtyp' => ['20-ŁA', '30-ŁA'],
            ],
            [
                'id' => '2', 
                'nazwa' => 'Wąż ssawny',
                'typ' => ['W25', 'W38', 'W42', 'W52', 'W75', 'W110',],
                'podtyp' => ['1600-ŁA', '2500-ŁA'],
            ],
            [
                'id' => '3', 
                'nazwa' => 'Noszak do węży',
            ],
            [
                'id' => '4', 
                'nazwa' => 'Mostek przejazdowy',
            ],
            [
                'id' => '5', 
                'nazwa' => 'Zwijadło do węży',
            ],
            [
                'id' => '6', 
                'nazwa' => 'Akcesoria do węży',
                'typ' => ['Siodełko wężowe', 'Trzymak do mocowania łączników', 'Drut do taśmowania', 'Hak do węży', 'Maszynka do taśmowania węży', 'Myjka do węży'],
            ],
        ]
    ];


    public $ratownictwo_tech = [
        'id' => 'K_RATOWNICTWO_TECHNICZNE',
        'nazwa' => 'Ratownictwo techniczne',
        'producent' => ['Ansell', 'Cestus', 'Drager', 'HexArmor'],
        'rodzaj' => [
            
            [
                'id' => '2', 
                'nazwa' => 'Sprzęt hydrauliczny',
                'typ' => ['Agregaty hydrauliczne', 'Nożyce hydrauliczne', 'Rozpieracze ramieniowe', ],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Mostek Przejazdowy',
                'typ' => ['Gumowy', 'Drewniany'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Lampa błyskowa',
                'typ' => ['Błyskowa lampa ostrzegawcza LED - na magnes', ' Lampa drogowa ostrzegawcza jednobateryjna LED typ 186','Zestaw lapek na jezdnie (odpornych na najechanie autem)'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Taśma ostrzegawcza',
                'typ' => ['Biało-czerwona', 'Żółto-czarna '],
                'podtyp' => ['25m', '50m','100m'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Pachołek ostrzegawczy',
                'typ' => ['Sztywny', 'Rozkładany'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Kliny stabilizujące',
                'typ' => ['Schodkowe PCV', 'Klin trójkątny PCV','Plaster miodu PCV'],
                'podtyp' => ['Podtyp 1', 'a'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Osłona na kierownicę',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ], [
                'id' => '1', 
                'nazwa' => 'Osłona na ostre krawędzie',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Pas transportowy z klamrą',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Lizak do kierowania ruchem',
                'typ' => ['Zwykły', 'Świetlny'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Kamizelka odblaskowa',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Miotła ulicznica',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'a'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Śewnik sorbentu',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ], [
                'id' => '1', 
                'nazwa' => 'Opryskiwacz Sintanu',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Łopata',
                'typ' => ['Metalowy trzonek', 'Drewniany trzonek'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Szpadel',
                'typ' => ['Metalowy trzonek', 'Drewniany trzonek'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Mata pod sprzęt',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Parawan',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'a'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Wspornik progowy kątowy',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Zestaw do cięcia pedałów',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Zestaw do wyważania drzwi',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            
        ]
    ];

    public $wyposazenie_strazaka = [
        'id' => 'K_WYPOSAZENIE_STRAZAKA',
        'nazwa' => 'Wyposażenie osobiste strażaka',
        'producent' => [' Dragon','Drager','Kalisz','Vulkan','Rosenbauer','Gallet', 'Inna wpisz nazwę producenta'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Hełm Strażacki','Hełm Strażacki techniczny',
                'typ' => [' HPS 7000 PRO PL5',' HPS 7000 PRO PL4 z latarką czołową LED','HPS 7000 PRO PL3','Heros Titan','F1XF z kołnierzem aramidowym','F1XF z kołnierzem  aluminizowanym trójwarstwowym','NEO TnOt z wizjierem transparentnym','NEO MnO z wizjerem metalizowanym','HT 05',' Vulcan ST','PAB MP2','Tytan Neo',' Heros Matrix ','MSA F2XR',' HPS 3500'],
                'podtyp' => ['Kolor biały','Kolor czerwony', 'Kolor żółty'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Kominiarka strażacka ',
                'typ' => [' GO-02K, aramidowa, warstwa podjedyncza', ' KS-1 Kermel / Viskoza',' Eagle FR Regular Kermel',' Ballyclare Kermel','Ballyclare PBI',' Eagle FR Regular PBI',' Eagle FR Prevent'],
                'podtyp' => ['Kolor biały','Kolor karmel','Kolor granatowy','Kolor brązowy'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Nóż', 'Chwytak do zapinek tapicerskich', 'Pas strażacki', 'Plecak do pożarów traw i lasów',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            
        ]
    ];

    public $rekawice = [
        'id' => 'K_REKAWICE',
        'nazwa' => 'Rękawice strażackie',
        'producent' => ['ANSELL', 'Cestus', "FHR &  BRANDBULL", 'HexArmor','Rosenbauer','Holik', ],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Rękawice pożarnicze specjalne',
                'typ' => ['Z gumką', 'Z mankietem'],
                'podtyp' => ['Jasne', 'Ciemne'],
            ],
            [
                'id' => '2', 
                'nazwa' => 'Ręakwice techniczne',
                'typ' => ['Techiczne 1', 'Techniczne 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
        ]
    ];

    public $agregat_pradotworczy = [
        'id' => 'K_AGREGAT_PRANDATWORCZY',
        'nazwa' => 'Agregat prądotwórczy',
        'producent' => ['Honda', 'KOSHIN', 'PH Pavlis Hartman', 'STIHL' ],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Jednofazowy',
                'typ' => ['Przenośne', 'Przewoźne'],
            ],
            [
                'id' => '2', 
                'nazwa' => 'Trójfazowe',
                'typ' => ['Przenośne', 'Przewoźne'],
            ],
        ]
    ];

    public $sprzent_spalinowy = [
        'id' => 'K_SPRZET_SPALINOWY',
        'nazwa' => 'Sprzęt spalinowy',
        'producent' => ['Honda', 'KOSHIN', 'PH Pavlis Hartman',          'STIHL', 'Husqvarna', 'Echo', 'Nac', 'Makita', 'Stiga',
            'Oleo-Mac', 'Shindaiwa'],
        'rodzaj' => [
            
             [
                'id' => '1', 
                'nazwa' => 'Pilarka do drewna',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '2',
                'nazwa' => 'Przecinarka do stali i betonu',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '3', 
                'nazwa' => 'Piła ratownicza',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
        
        ]
    ];

    public $aparaty_powietrzne_i_akcesoria = [
        'id' => 'K_APARATY_POWIETRZNE_I_AKCESORIA',
        'nazwa' => 'Aparaty powietrzne i akcesoria',
        'producent' => ['FENZY & Honeywell ', 'MSA', 'Dräger'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'FENZY',
                'typ' => ['Aeris COMFORT', 'X-PRO'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '2', 
                'nazwa' => 'MSA',
                'typ' => ['M1 FIX', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '3', 
                'nazwa' => 'Dräger',
                'typ' => ['PSS 4000', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '4', 
                'nazwa' => 'Maska OptiPro',
                'typ' => ['Zaczepy do hełmu paskowe', 'Zaczepy do hełmu zatrzaski'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '5', 
                'nazwa' => 'Maska Opti',
                'typ' => ['Zaczepy do hełmu paskowe', 'Zaczepy do hełmu zatrzaski'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '6', 
                'nazwa' => 'Maska MSA G1',
                'typ' => ['Zaczepy do hełmu paskowe', 'Zaczepy do hełmu zatrzaski'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '7', 
                'nazwa' => 'Butla Stalowa',
                'typ' => ['6 litrów 300 bar bez ogranicznika', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '8', 
                'nazwa' => 'Butla Kompozytowa',
                'typ' => [' 6,8l 30 lat', ''],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '9', 
                'nazwa' => 'Pokrowiec do butli kompozytowej',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Pokrowiec do butli stalowej',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '10', 
                'nazwa' => 'Pokrowiec na maskę',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '11', 
                'nazwa' => 'Sygnalizator bezruchu',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
        ]
    ];

    public $ubrania = [
        'id' => 'K_UBRANIA',
        'nazwa' => 'Ubrania ',
        'producent' => ['FHR &  BRANDBULL', 'Rosenbauer','Scantex','Supron 1','Subor','Ballyclare','RAPTOR NXT','PREDATOR','CROSSFIRE',],
        'rodzaj' => [
            [
                'id' => '1',
                'nazwa' => 'Specjalne typu NOMEX',
                'typ' => ['Standardowe', 'Lekkie'],
                'podtyp' => ['Ciemne', 'Jasne'],
            ],
            [
                'id' => '1',
                'nazwa' => 'Specjalne typu Żaroodporne',
                'typ' => ['Lekkie', 'Średnie','Ciężkie'],
                'podtyp' => ['Jednoczęściowy ', 'Dwuczęściowy','Inny'],
            ],
            [
                'id' => '1',
                'nazwa' => 'Specjalny typu Kombinezon do usówania os i szerszeni ',
                'typ' => ['Jednowarstwowy', 'Dwuwarstwowy','Trójwarstwowy'],
                'podtyp' => ['Ciemne', 'Jasne'],
            ],
            [
                'id' => '2', 
                'nazwa' => 'Koszarowe',
                'typ' => ['2-częściowe', '3-częściowe','4-częściowe'],
                'podtyp' => ['Ciemne', 'Jasne'],
            ],
            [
                'id' => '3', 
                'nazwa' => 'Wyjściowe',
                'typ' => ['Marynarka i spodnie','Koszula biała długi rękaw','Koszulka typu T-shirt STRAŻ','Sznur galowy','Czapka rogatywka','Krawat','Spinka do krawata','Pagony do koszuli','Imiennik','Baretka','Pasek do spodni','Kurtka 3/4 zimowa','Płaszcz zimowy','Rękawice czarne skórzane','Sztormiak','Dystynkcje członków OSP',],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '4', 
                'nazwa' => 'Sportowe',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '5', 
                'nazwa' => 'Ubrania dla MDP',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '6', 
                'nazwa' => 'Pozostałe',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],

        ],
    ];    
     
    public $sprzet_gasniczy = [
        'id' => 'K_SPRZET_GASNICZY',
        'nazwa' => 'Sprzęt gaśniczy',
        'producent' => ['Producent 1', 'Producent 2'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Koc gaśniczy',
                'typ' => ['Duży', 'Mały'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '2', 
                'nazwa' => 'Gaśnica',
                'typ' => ['Proszkowa (A,B,C lub B,C)', 'Śniegowa CO2 (B)','Pianowa (A,B)','Wodno mgłowa (A,F)','gaśnica na gaz FE 36 (B,C)','Przewoźne'],
                'podtyp' => ['1 kg', '2 kg','3 kg','4 kg','6 kg','9 kg','12 kg','36 kg'],
            ],
            
        ]
    ]; 
    
    public $ratownictwo_medyczne = [
        'id' => 'K_RATOWNICTWO_MEDYCZNE',
        'nazwa' => 'Ratownictwo medyczne',
        'producent' => ['Box med medical','Philips', 'Inna wpisz nazwę producenta'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Deska ortopedyczna',
                'typ' => ['Dla dorosłego', 'Dla dziecka'],
                'podtyp' => ['Bez osprzętu', 'Z 4 pasami','Z 4 pasami i zagłówkami'],
            ],
            [
                'id' => '2', 
                'nazwa' => 'Plecak PSP/OSP-R1',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '3', 
                'nazwa' => 'Torba PSP/OSP-R1',
                'typ' => ['Z butlą tlenową', 'Bez butli tlenowej','Z respiratotem'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '4', 
                'nazwa' => 'Defibrylatory ratownicze',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '5', 
                'nazwa' => 'Szyny Kramera',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '6', 
                'nazwa' => 'Elementy zestawów  R1',
                'typ' => ['Pasy', 'Zgłówki'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            
        ]
    ]; public $ratownictwo_wodne = [
        'id' => 'K_RATOWNICTWO_WODNE',
        'nazwa' => 'Ratownictwo wodne',
        'producent' => ['EQUES','Kevisport','NTS-NEO Gloves', 'Inna wpisz nazwę producenta'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Lina ratownicza na bębnie 50 m',
                'typ' => ['Średnica 6mm', 'Średnica 10mm'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Buty neoprenowe ',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Dwuczęściowy kombinezon wypornościowy',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Kaptur neoprenowy',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Kask ratownik KSP do rat. wodnego',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Kombinezon polarowy',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Kombinezon suchy',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'a'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Rękawiczki neoprenowe',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Skafander suchy ',
                'typ' => ['lekki techniczny', 'lodowo-ratowniczy'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Kamizelka asekuracyjna',
                'typ' => ['Z uprzężą', 'Bez uprzęży','Standardowa'],
                'podtyp' => ['50 N','80 N','100 N'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Boja - ratownicza (PAMELKA)',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'ABC nurkowe (maska, fajka, płetwy)',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Bosak ratowniczy aluminiowy',
                'typ' => [' Dł. 1,2 m', 'Dł. 4 m'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Koło ratunkowey',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'a'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Lina asekuracyjna w zasobniku',
                'typ' => ['20 m', '40,m','60 m','80 m'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Lornetka   IPX7, pływająca',
                'typ' => ['Wodoodporna', 'Zwykła '],
                'podtyp' => ['Pływająca', 'Zatapialna'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Megafon tuba',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Nóż ratowniczy',
                'typ' => ['Zawieszany', 'Składany'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Pas ratowniczy "WĘGORZ"',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Rzutka ratownicza 25 m x 6 mm',
                'typ' => ['20 m', '25 m'],
                'podtyp' => ['6 mm', '8 mm','10 mm'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Ponton ratowniczy',
                'typ' => ['Z silnikiem', 'Bez silnika'],
                'podtyp' => ['4 osobowy', '6 osobowy','8 osobowy'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Sanie lodowe',
                'typ' => ['sytem woda-lód', 'Zwykłe'],
                'podtyp' => [' Z silnikiem', '2 szt. pagaje'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Płetwy',
                'typ' => ['Paskowe', 'Kaloszowe','Do butów neoprenowych'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Wodery',
                'typ' => ['Spodniobuty', 'Kaloszowe','Zaczepiane do pasa'],
                'podtyp' => ['Podtyp 1', ''],
            ],
        ]
    ]; 
    
    public $ratownictwo_chemiczno_ekologiczne = [
        'id' => 'K_RATOWNICTWO_CHEMICZNO_EKOLOGICZNE',
        'nazwa' => 'Ratownictwo chemiczno-ekologiczne',
        'producent' => ['Supon','FaceSeal', 'Inna wpisz nazwę producenta'],
        'rodzaj' => [
            
            [
                'id' => '1', 
                'nazwa' => 'Kombinezon chemiczny','Ubranie gazoszczelne VPS typ CV/VP1','Ubranie gazoszczelne FLASH Typ T-ET-bez wentylacji',
                'typ' => ['Tychem 600 F','Tychem 400','Tychem 2000','Tychem 4000 S','Tychem 6000 S',' SPACEL 3000','','PRO-CHEM IV F','Kat. I','Kat. III','Kat. III'],
                'podtyp' => ['typ 1','typ 2', 'typ 3'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Odtłuszczacz SINTAN',
                'typ' => ['5 L', '10 L','15 L','20 L'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Ręczny dozownik (rozsiewacz) sorbentu',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Sorbent granulat ',
                'typ' => ['10 kg', ' 20 kg'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Środek pianotwórczy Roteor M PREMIUM 3%',
                'typ' => ['25 kg', '50 kg','1000 kg'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Pakiet do dekontaminacji wstępnej (zawiera podstawowe ubrania zastępcze dla osób, które zostaty poddane działaniom prowadzonym w trybie pilnym na miejscu zdarzenia, w celu negatywnego oddziaływania na nie czynnika skażającego (chemicznego, biologicznego i promieniotwórczego). ',
                'typ' => ['20 zestawów', '40 zestawów'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Namiot pneumatyczny sypialny',
                'typ' => ['Typ 2 przęsłowy', 'Typ 3 przęsłowy'],'Typ 4 przęsłowy',
                'podtyp' => ['Pomarańczowy ','Szary'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Wiadro na substancje niebezpieczne',
                'typ' => ['Typ 10 L', 'Typ 20 L'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Beczka na substancje niebezpieczne',
                'typ' => ['Typ 30 L', 'Typ 60 L','Typ 120 L','Typ 200 L'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Zbiornik na brezętowy na substancje ropopochodne',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Drabina słupkowa',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Drabina słupkowa',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            ],
        ];
    
    
    public $drabiny = [
        'id' => 'K_DRABINY',
        'nazwa' => 'Drabiny',
        'producent' => ['Producent 1', 'Inna wpisz nazwę producenta'],
        'rodzaj' => [
        [
            'id' => '1', 
            'nazwa' => 'Drabina nasadkowa DN - 2,73 m',
            'typ' => ['Drewniana ', 'Aluminiowa'],
            'podtyp' => ['Podtyp 1', 'Podtyp 2'],
        ],
        [
            'id' => '1', 
            'nazwa' => 'Drabina pożarnicza',
            'typ' => ['Drewniana ', 'Aluminiowa'],
            'podtyp' => ['Podtyp 1', 'Podtyp 2'],
        ],
        [
            'id' => '1', 
            'nazwa' => 'Drabina pożarnicza z podporami',
            'typ' => ['Drewniana ', 'Aluminiowa'],
            'podtyp' => ['Podtyp 1', ''],
        ],
        [
            'id' => '1', 
            'nazwa' => 'Drabina słupkowa',
            'typ' => ['Typ 1', 'Typ 2'],
            'podtyp' => ['Podtyp 1', ''],
        ],
        [
            'id' => '1', 
            'nazwa' => 'Drabina hakowa',
            'typ' => ['Typ 1', 'Typ 2'],
            'podtyp' => ['Podtyp 1', ''],
        ],
        [
            'id' => '1', 
            'nazwa' => 'Drabina teleskopowa',
            'typ' => ['Typ 1', 'Typ 2'],
            'podtyp' => ['Podtyp 1', 'a'],
        ],
        
    ]];
    
    //'Latarki reflektory i szperacze','Latarki kątowe','Latarki na hełm strażacki','Latarki strażackie - pozostałe','Uchwyty do latarek strażackich']
    public $latarki = [
        'id' => 'K_LATARKI',
        'nazwa' => 'Latarki',
        'producent' => ['Producent 1',' SURVIVOR LED',' PELI',' NIGHTSTICK INTRANT','M-FIRE',' Mactronic','','','', 'Inna wpisz nazwę producenta'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Latarka',
                'typ' => ['Ręczna','Kątowa','Szperacz','Reflektor dalekosiężny','Nahełmowa'],
                'podtyp' => ['Halogenowa', 'LED'],
            ],
            
        ]];
    
    public $radiotelefony = [
        'id' => 'K_RADIOTELEFONY',
        'nazwa' => 'Radiotelefony',
        'producent' => ['Motorola','Hytera','Inna wpisz nazwę producenta'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Przenośna',
                'typ' => ['Analogowa', 'Cyfrowa'],
                'podtyp' => ['GP 340','GP 340', 'DP4600e','DP4601e z GNSS','DP2600e','R7 Capable','R7 Premium'],
            ],
            [
                'id' => '2', 
                'nazwa' => 'Przewoźna',
                'typ' => ['Analogowa', 'Cyfrowa'],
                'podtyp' => ['DM4600e','DM1400', 'DM4601e z'],
            ],
            [
                'id' => '3', 
                'nazwa' => 'Stacjonarna',
                'typ' => ['Analogowa', 'Cyfrowa'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '4', 
                'nazwa' => 'Bateria',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', '',]
            ],
            [
                'id' => '5', 
                'nazwa' => 'Akcesoria',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1',] 
            ],
            [
                'id' => '1', 
                'nazwa' => 'Gruszka ',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Mikrofonogłośnik w kształcie gruszki ',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Łączność podhełmowa',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            
        ]
    ];


    public $podreczny_sprzet_strazaka = [
        'id' => 'K_PODRECZNY_SPRZET_STRAZAKA',
        'nazwa' => 'Podręczny sprzęt strażaka',
        'producent' => ['Inna wpisz nazwę producenta'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Sprzęt gaśniczy',
                'typ' => ['Hydronetka','Tłumica','Sito kominowe','Sito kominowe składane','Koc gaśniczy'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ], [
                'id' => '1', 
                'nazwa' => 'Sprzęt burzący',
                'typ' => [ 'bosak podręczny',' bosak ciężki','bosak lekki',' bosak strzechowy','bosak sufitowy','Topór strażacki ciężki',' Łom', 'Siekiera','Młot 5kg','Młot 8 kg','Kilof','Kifor','Łapka do gwoździ','Nożyce do prętów małe ','Nożyce do prętów duże','Maczeta','Huligan ', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            
            
        ]
    ];
    public $wypozazenie_pojazu = [
        'id' => 'WPOSAZENIE_POJAZDU',
        'nazwa' => 'Wyposażenie pojazdu',
        'producent' => ['Dragon Winch','WARN','ALMA','Stolarczyk','Świdnica','Ziegler','Ruberg','Rosenbauer','Magirus','Johstadt', 'Inna wpisz nazwę producenta'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Autopompa',
                'typ' => ['16/8', '32/8'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Wciągarka',
                'typ' => ['5 ton', '7 ton'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Koło zapasowe',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Działko samochodowe',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Maszt oświetleniowy',
                'typ' => ['500 W', '1000 W'],
                'podtyp' => ['Halogenowe', 'Ledowe'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Szperacz pogorzeliskowy',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Nawigacja',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Zestaw kluczy do wymiany kół',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Gaśnica mała ',
                'typ' => ['1 kg', '2 kg'],
                'podtyp' => ['Podtyp 1', 'a'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Trójkąt ostrzegawczy',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Kamera cofania',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', ''],
            ],
            
        ]
    ];
    public $wyposarzenie_remizy = [
        'id' => 'WYPOSAZENIE_REMIZY',
        'nazwa' => 'Wyposażenie remizy',
        'producent' => ['Producent 1', 'Inna wpisz nazwę producenta'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Meble',
                'typ' => ['Stół','Krzeslo zwykłe', 'Krzesło Tapicerowane','Biurko','Biurko komputerowe','Komputer stacionarny','Laptop','Drukarka','Monitor','Telewizor','Rzutnik projektor','Ekran rozwijany','Tablica','Regał zwykły', 'Regał metalowy','Szafa','Szafa ubraniowa','Sztandar','Gablota do sztandaru','Półka','Wieszak stojący','Wieszak ścienny','Bojler do grzania wody','Przepływowy podgrzewacz wody','Kosz na śmieci','Czajnik elektryczny','Kuchenka elektryczna','Grzejnik elektryczny','Odkurzacz','Sprężąrka powietrzna','Prostownik','Brama panelowa','Pralka do ubrań','Suszarka do ubrań','Suszarka do ubrań specjalnych stojąca','Syrena druhna ręczna ','Syrena zewnętrzna elektryczna ','Antena DSP'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            
           
        ]
    ];
    public $sprzet_do_zawodow = [
        'id' => 'SPRZET_DO_ZAWODOW',
        'nazwa' => 'Nazwa kategorii',
        'producent' => ['Producent 1', 'Inna wpisz nazwę producenta'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Prądownica sportowa gwintowana ',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            [
                'id' => '1', 
                'nazwa' => 'Nazwa rodzaju',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            
            
        ]
    ];

    public $pozostaly_sprzet = [
        'id' => 'K_POZOSTALY_SPRZET',
        'nazwa' => 'Pozostały sprzęt',
        'producent' => ['Producent 1', 'Inna wpisz nazwę producenta'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Kamera termowizyjna',
                'typ' => [' FLIR K55','FLIR K1', 'FLIR K33','HIKMICRO Eco-V 96x96','HIKMICRO M11W 191x144','Kamera termowizyjna HIKMICRO B20 256x192','HIKMICRO M20 256x192',' HIKMICRO FB21 256x192', 'HIKMICRO G31',' HIKMICRO FT31 384x288, HIKMICRO M30 384x288',' HIKMICRO BX20 ATEx 256x192','sytuacyjna FLIR K2',' Seek Thermal FirePRO', 'Seek Thermal AttackPRO'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
            
        ]
    ];

    public $nowa = [
        'id' => 'K_NOWA',
        'nazwa' => 'Nazwa kategorii',
        'producent' => ['Producent 1', 'Producent 2'],
        'rodzaj' => [
            [
                'id' => '1', 
                'nazwa' => 'Nazwa rodzaju',
                'typ' => ['Typ 1', 'Typ 2'],
                'podtyp' => ['Podtyp 1', 'Podtyp 2'],
            ],
    ]];
   
}


