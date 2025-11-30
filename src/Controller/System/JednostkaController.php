<?php

namespace App\Controller\System;

use App\Controller\BaseController;
use App\Entity\Strazak\Strazak;
use App\Entity\System\Jednostka;
use App\Entity\System\License;
use App\Entity\System\Settings;
use App\Repository\Strazak\StrazakRepository;
use App\Repository\System\DictRepository;
use App\Repository\System\JednostkaRepository;
use App\Repository\System\LicenseRepository;
use App\Repository\System\SettingsRepository;
use App\Service\SprzetKategorie2\CategoriesService;
use App\Service\SprzetLokalizacjeService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use function App\Util\asArray;

/*
tworzenie jednostki: - trzeba byc zalogowanym (token)
    - jednostkę tworzy uzytkownik - moze byc ownerem tylko 1 jednostki; admin nie zaklada jednostek (bo nie zarzadza nimi)
    - owner_id - wlasciciel - ma specjalne uprawnienia + rola admin 

    po utworzeniu jednostki: 
        uzytkownik który utworzył, jest ownerem jednostki 
        tworzony jest strazak powiązany z tym uzytkownikiem (imie, nazwisko, email, funkcja: prezes) - pole user_id
        nadanie roli strazakowi (w strazaku: rola=1 - admin)
        strazak jest dodawany do tej jednostki (strazak ma pole: jednostka_id) - strazak tylko w jednej jednostce
        tworzy sie licencja przypisana do jednostki (typ:jednostka); jednostka_id - wskazuje na jednostke
        
*/

#[Route(path: 'v1/system/jednostka')]
class JednostkaController extends BaseController {

    public function __construct(JednostkaRepository $repo, 
        protected StrazakRepository $strazakRepo, 
        protected LicenseRepository $licRepo,
        DictRepository $dictRepo,
        protected SettingsRepository $settingsRepo,
        protected CategoriesService $sprzetKatService2,
        protected SprzetLokalizacjeService $sprzetLokalizacjeService
        ) {
        $this->repo = $repo;
        $this->dictRepo = $dictRepo;
    }

    protected function checkPermissions(string $action, mixed &$data, Request $req): array {
        /** @var Jednostka */ $jedn = $data; 
        if( $this->user->isSuperAdmin() ) return [];

        if( $action == 'list' ) { 
            if( $this->user->isNadzorca() ) {
                if( $this->session->getIsActiveLicense() ) return []; //nadzorca może przeglądać jednostki
                return ['Licencja Nadzorcy nieaktywna'];
            }
            return ['Nie znaleziono']; //strazak nie moze przegladac jednostek
        }

        if( $action == 'create' ) {
            if( $this->user->isNadzorca() ) return ['Nie możesz być właścicielem Jednostki OSP'];
            if( $this->user->isStrazak() && $this->user->getOwned()->count() == 0 ) return [];
            return ['Możesz być właścicielem tylko jednej Jednostki OSP'];
        }

        if( !$this->user->czyNalezyDoJednostki( $jedn ) ) return ['Nie należysz do tej Jednostki OSP'];

        if( $action == 'get' ) { return []; }

        if( $action == 'update' ) {
            if( $this->strazak && $this->strazak->isAdmin() ) return [];
            return ['Nie masz odpowiednich uprawnień'];
        }

        if( $action == 'delete' ) {
            if( $this->user->czyWlasciciel( $jedn ) ) return [];
            return ['Nie masz odpowiednich uprawnień'];
        }

        return [];
    }

    //tworzenie jednostki
    protected function onCreate(mixed &$data, Request $req): array {
        /** @var Jednostka */ $jednostka = $data; 
        $jednostka->setOwner( $this->user ); //ustawienie własciciela jednostki
        $skrot = strtoupper(mb_substr($this->jednostka->getMiejscowosc(), 0, 3));
        $jednostka->setSkrot($skrot);
        
        //utworzenie strazaka - administratora, powiązanego z uzytkownikiem, który tworzy jednostkę
        $strazak = Strazak::fromUser( $this->user );
        $strazak->setJednostka( $jednostka ); //strazak dodawany do jednostki
        $strazak->setRole( 1 );//admin jednostki + wlasciciel
        //TODO: nadanie funkcji: prezes
        $this->strazakRepo->save( $strazak );
        $this->strazak = $strazak;
        
        //utworzenie testowej licencji jednostki: typ = 1 (dla jednostki), 7 dni
        $lic = License::create(1, 7);
        // $lic->setJednostka( $jednostka ); //przypisanie jednostki do licencji
        $jednostka->addLicense( $lic ); //przypisanie licencji do jednostki
        // $this->licRepo->save( $lic, true );
        
        //po utworzeniu jednostki - uzytkownik zalogowany do tej jednostki
        $this->session->setJednostka( $jednostka );
        $this->session->setIsActiveLicense( true );
        $this->session->updateDefaults();
        
        return [];
    }

    //tutaj posiadamy już id jednostki - jesteśmy after create
    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Jednostka */ $jednostka = $data; 
        $this->jednostka = $jednostka;
        
        $this->user->setCzyRejestracjaJednostki(false); //uzytkownik moze zarejestrowac jednostkę tylko raz
         //zapisanie jednostki do jakiej ostatnio zalogowany, w ustawieniach uzytkownika
         /** @var Settings */ $settings = $this->settingsRepo->findOneBy( 
            ['user' => $this->user->getId(), 'ident' => ZALOGOWANY_DO_JEDNOSTKI] );
         if( !$settings ) { $settings = new Settings(); }
         $settings->setUser( $this->user );
         $settings->setIdent( ZALOGOWANY_DO_JEDNOSTKI );
         $settings->setValue( $jednostka->getId() );
         $this->settingsRepo->save( $settings, true );

        //po rejestracji musimy przekazac do aplikacji odswiezone dane: user, jednostki, strazak 
        // $temp = [];
        // $temp['user'] = $this->user->asArray(true);
        // $temp['session'] = $this->session->asArray(); 
        // $temp['strazak'] = $this->strazak?->asArray() ?? [];
        // $temp['jednostki'] = [];
        // $temp['licenses'] = [];

        // foreach( $this->user->getStrazacy() as $s ) {
        //     $temp['jednostki'][] = $s->getJednostka()->asArray();
        // }
        // foreach( $jednostka->getLicenses() as $lic ) {
        //     $temp['licenses'][] = $lic->asArray();
        // }
        
        $res = [
            0 => $this->session,
            1 => '',
            2 => $this->getSessionData(),
        ];

         return $res;
    }


     protected function getSessionData() {
        $temp = [];
        $temp['user'] = $this->user->asArray(true);
        $temp['licenses'] = [];
        $temp['jednostki'] = [];
        $temp['magazyny'] = [];
        $temp['pojazdy'] = [];
        $temp['strazacy'] = [];

        if( $this->user->isStrazak() ) {    
            foreach( $this->user->getStrazacy() as $s ) {
                $temp['jednostki'][] = $s->getJednostka()->asArray();
            }
            $temp['strazak'] = $this->strazak?->asArray() ?? (object)[];

            if( $this->jednostka ) {
                $temp['licenses'] = asArray( $this->jednostka->getLicenses() );
            }
        }
        else if( $this->user->isNadzorca() ) {    
            $temp['jednostki'] = asArray( $this->user->getJednostki() );
            $temp['licenses'] = asArray( $this->user->getLicenses() );
        }

        $temp['dict'] = [];
        $temp['dict']['wyksztalcenie'] = asArray( $this->dictRepo->getWyksztalcenie() ) ;
        $temp['dict']['strazak_stopien'] = asArray( $this->dictRepo->getStopnieStrazackie() ) ;
        $temp['dict']['zarzad'] = asArray( $this->dictRepo->getZarzad() ) ;
        $temp['dict']['komisja'] = asArray( $this->dictRepo->getKomisja() ) ;
        $temp['dict']['badania'] = asArray( $this->dictRepo->getBadania() ) ;
        $temp['dict']['szkolenia'] = asArray( $this->dictRepo->getSzkolenia() ) ;
        $temp['dict']['prawo_jazdy'] = asArray( $this->dictRepo->getPrawoJazdy() ) ;
        $temp['dict']['paliwo'] = asArray( $this->dictRepo->getPaliwa() ) ;
        $temp['dict']['jm'] = asArray( $this->dictRepo->getJM() ) ;
        $temp['dict']['wyjazdy'] = asArray( $this->dictRepo->getWyjazdy() ) ;
        $temp['dict']['wyjazdy_gosp'] = asArray( $this->dictRepo->getWyjazdyGospodarcze() ) ;
        $temp['dict']['zawody'] = asArray( $this->dictRepo->getZawody() ) ;
        $temp['dict']['dokumenty'] = asArray( $this->dictRepo->getDokumenty() ) ;
        $temp['dict']['skladki'] = asArray( $this->dictRepo->getSkladki() ) ;
        $temp['dict']['formy_platnosci'] = asArray( $this->dictRepo->getFormyPlatnosci() ) ;

        $temp['strazacy'] = $this->getStrazacy();
        $temp['strazacy_full'] = $this->getStrazacyFull();
        // $temp['sprzet_kat'] = $this->sprzetKatService->getKategorie() ;
        $temp['sprzet_kat'] = [];
        $temp['sprzet_kategorie'] = $this->sprzetKatService2->getFlatCategories();
        $temp['lokalizacje'] = (object)$this->sprzetLokalizacjeService->getLokalizacje( $this->jednostka );

        //tutaj mozna dodac dodatkowe dane sprawdzane przy aktualizacji sesji, np czy sa nowe prosby o dołaczenie do jednostki

        return $temp;
    }

    protected function getStrazacy(): array {
        $strazacy = $this->strazakRepo->getStrazacy( $this->jednostka?->getId() ?? 0 );
        return asArray( $strazacy );
    }

    protected function getStrazacyFull(): array {
        $strazacy = $this->strazakRepo->getStrazacyFull( $this->jednostka?->getId() ?? 0 );
        return asArray( $strazacy );
    }
}