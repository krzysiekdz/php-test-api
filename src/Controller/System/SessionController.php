<?php

namespace App\Controller\System;

use App\Controller\BaseController;
use App\Entity\Inwentarz\PojazdLokalizacja;
use App\Entity\System\Jednostka;
use App\Entity\System\Session;
use App\Entity\System\Settings;
use App\Entity\System\User;
use App\Repository\Inwentarz\MagazynRepository;
use App\Repository\Inwentarz\PojazdLokalizacjaRepository;
use App\Repository\Inwentarz\PojazdRepository;
use App\Repository\Strazak\StrazakRepository;
use App\Repository\System\DictRepository;
use App\Repository\System\JednostkaRepository;
use App\Repository\System\SessionRepository;
use App\Repository\System\SettingsRepository;
use App\Repository\System\UserRepository;
use App\Service\InitialDataService;
use App\Service\SprzetKategorie2\CategoriesService;
use App\Service\SprzetKatService;
use App\Service\SprzetLokalizacjeService;
use App\Service\TokenService;
use App\Util\ResponseData;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\asArray;

#[Route(path: 'v1/system/sessions')]
class SessionController extends BaseController {

    private int $session_time = 60 * 12; //minuty

    public function __construct(
        SessionRepository $repo, 
        protected UserRepository $userRepo,
        protected SettingsRepository $settingsRepo,
        protected JednostkaRepository $jednostkaRepo,
        protected DictRepository $dictRepo,
        protected EntityManagerInterface $em,
        protected TokenService $tokenService,
        protected MagazynRepository $magazynRepo,
        protected PojazdRepository $pojazdRepo,
        protected PojazdLokalizacjaRepository $pojazdLokRepo,
        protected StrazakRepository $strazakRepo,
        protected SprzetKatService $sprzetKatService,
        protected InitialDataService $initialDataService, 
        protected CategoriesService $sprzetKatService2,
        protected SprzetLokalizacjeService $sprzetLokalizacjeService,
        ) {
        $this->repo = $repo;
    }

    protected function passTokenAsId() { return true; } //token sesji przekazywany jako id rekordu - tylko w tym kontrolerze

    protected function isSessionRequired(string $action): bool { 
        if( $action == 'create' ) return false;
        return true;
    }

    

    protected function checkPermissions(string $action, mixed &$data, Request $req): array {
        if ( $this->user && $this->user->isSuperAdmin() ) { return []; }
        if($action == 'list') { return ['Nie znaleziono']; }
        return [];
    }

    protected function canGetByIntId(): bool { return false; } //rekordy pobieramy po tokenie, a nie po id rekordu

    //logowanie - tworzenie sesji (create)
    protected function onCreate(mixed &$data, Request $req): array {
        $err = [];
        /** @var Session */ $session = $data;
        $email = $req->request->get('email', '');
        $pass = $req->request->get('password', '');
        
        /** @var User */ $user = $this->userRepo->findOneBy(['email' => $email]);
        if( $user ) {
            $u2 = new User();
            $u2->setPasswordHash($pass);
            if( $u2->getPasswordHash() != $user->getPasswordHash() ) { $err[] = 'Podano niepoprawny e-mail lub hasło'; }
            else {
                //czy uzytkownik został aktywowany?
                if( $user->isNotActive() )  { $err[] = 'Musisz aktytować konto. Sprawdź pocztę e-mail.'; }
                else if( $user->isBlocked() )  { $err[] = 'Twoje konto zostało zablokowane.'; }
                else {//status = konto aktywne
                    //tylko 1 sesja per użytkownik
                    $curr_session = $this->repo->findOneBy( ['user' => $user->getId(), 'app_type' => $session->getAppType()] );
                    if( $curr_session ) { $this->repo->remove( $curr_session ); }
                    
                    //do jakiej jednostki zalogowac - sprawdzenie settings
                    /** @var Settings */ $settings = $this->settingsRepo->findOneBy(['user' => $user, 'ident' => ZALOGOWANY_DO_JEDNOSTKI]);
                    if(!$settings) { 
                        //jeśli nie ma wpisu w settings, to sprawdzamy, czy uzytkownik nalezy do jakiejs jednostki
                        $jednostka = $user->getDowolnaJednostka();
                        if( $jednostka ) {
                            //tworzymy nowy wpis w settings
                            $settings = new Settings();
                            $settings->setUser( $user );
                            $settings->setIdent( ZALOGOWANY_DO_JEDNOSTKI );
                            $settings->setValue( $jednostka->getId() );
                            $this->settingsRepo->save( $settings );
                        }
                    }
                    else { //pobranie jednostki, do ktorej ostatnio bylismy zalogowani
                        $jednostka_id = (int) $settings->getValue(); 
                        /** @var Jednostka */ $jednostka = $this->jednostkaRepo->find( $jednostka_id );
                        if( !$jednostka  ) {
                            $jednostka = $user->getDowolnaJednostka();
                            if( $jednostka ) {
                                $settings->setValue( $jednostka->getId() );
                                $this->settingsRepo->save( $settings );
                            }
                        }
                    }

                    if( $jednostka ) { //logowanie do jednostki
                        $session->setJednostka( $jednostka );
                        if( $user->isStrazak() ) { //jesli to strazak - patrzymy, czy aktywna licencja dla jednostki
                            $session->setIsActiveLicense( $jednostka->hasActiveLicense() );
                        } 
                    }

                    if ( $user->isNadzorca() ) {//jesli to nadzorca - patrzymy, czy aktywna licencja nadzorcy, a nie jednostki
                        $session->setIsActiveLicense( $user->hasActiveLicense() );
                    }

                    //ustawiamy nową sesję
                    $session->setUser( $user );
                    $session->setToken( $user->getEmail() );
                    $session->updateValidity( $this->session_time );

                    //zapisanie czasu ostatniego logowania w danych uzytkownika - do statystyk
                    if( $session->isOnBrowser() ) {
                        $user->setLastOnBrowser( new \DateTime('now') );
                    } 
                    else { //onMobile
                        $user->setLastOnMobile( new \DateTime('now') );
                    }
                    
                }
            }
        }
        else {
            $err[] = 'Podano niepoprawny e-mail lub hasło';
        }
        

        return $err;
    }

    protected function findItem(string $id, Request $req) {
        return  $this->repo->findOneBy(['token' => $id]);
    }

    protected function onGet(mixed &$data, Request $req): array {
        /** @var Session */ $session = $data;
        if( !$session->isValid() )  {
            $this->repo->remove( $session, true );
            return ['Sesja wygasła'];
        }
        return [];
    }

    protected function onUpdate(mixed &$data, Request $req): array {
        /** @var Session */ $session = $data;
        $user = $this->user;

        if( !$session->isValid() )  {
            $this->repo->remove( $session, true );
            return ['Sesja wygasła'];
        }
        $session->updateValidity( $this->session_time );

        //opcja: zmiana jednostki, do jakiej jestesmy zalogowani
        $jednostka_id = $req->request->get('jednostka', 0);
        if( $jednostka_id ) { 
            /** @var Jednostka */ $jednostka = $this->jednostkaRepo->find( $jednostka_id );
            if( $this->user->czyNalezyDoJednostki( $jednostka ) ) {
                $session->setJednostka( $jednostka );
                $this->jednostka = $jednostka;
                $this->magazyn = $this->magazynRepo->getDefault( $jednostka );
                if( $user->isStrazak() ) {
                    $this->strazak = $user->getStrazakWJednostce( $jednostka );
                }

                /** @var Settings */ $settings = $this->settingsRepo->findOneBy(['user' => $user, 'ident' => ZALOGOWANY_DO_JEDNOSTKI]);
                $settings->setValue( $jednostka->getId() );
                $this->settingsRepo->save( $settings );
            }
        } 

        //odswiezenie stanu licencji
        $jednostka = $session->getJednostka();
        if( $jednostka && $user->isStrazak() ) { 
            $session->setIsActiveLicense( $jednostka->hasActiveLicense() );
        }
        else if ( $user->isNadzorca() ) {//jesli to nadzorca - patrzymy, czy aktywna licencja nadzorcy, a nie jednostki
            $session->setIsActiveLicense( $user->hasActiveLicense() );
        }

        return [];
    }


    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Session */ $session = $data;
        $this->restoreSession($req, $this->em, $session->getToken(), $this->tokenService);
        $ini = $this->ensureInitialData();
        $temp = $this->getSessionData();
        $res = [
            0 => $data,
            1 => '',
            2 =>  array_merge($ini, $temp),
        ];
        return $res;
    }

    protected function ensureInitialData(): array {
        $r = [];
        if( $this->user->isStrazak() ) {
            if( $this->jednostka ) {
                $k1 = $this->initialDataService->createSzkolenieSkierowanieKonfig( $this->jednostka );
                $r['szkolenie_skierowanie_konfig'] = $k1?->getId() ?? 0;

                $this->initialDataService->checkMagazyn( $this->jednostka );
                $this->initialDataService->checkPojazd( $this->jednostka );
                $this->initialDataService->checkPojazdLokalizacja( $this->jednostka );
            }
        }

        return $r;
    }

    protected function afterUpdate(mixed &$data, Request $req): array {
        if($req->request->get('refresh')) { //wyslanie dodatkowych danych przy odswiezeniu sesji: sesja, user, jednostki
            $ini = $this->ensureInitialData();
            $temp = $this->getSessionData();
            $res = [
                0 => $data,
                1 => '',
                2 =>  array_merge($ini, $temp),
            ];
            return $res;
        }
        return [];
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

        $temp['magazyny'] = $this->getMagazyny();
        $temp['pojazdy'] = $this->getPojazdy();
        $temp['pojazdy_skrytki'] = $this->getPojazdySkrytki();
        $temp['strazacy'] = $this->getStrazacy();
        $temp['strazacy_full'] = $this->getStrazacyFull();
        // $temp['sprzet_kat'] = $this->sprzetKatService->getKategorie() ;
        $temp['sprzet_kat'] = [];
        $temp['sprzet_kategorie'] = $this->sprzetKatService2->getFlatCategories();
        $temp['lokalizacje'] = (object)$this->sprzetLokalizacjeService->getLokalizacje( $this->jednostka );

        //tutaj mozna dodac dodatkowe dane sprawdzane przy aktualizacji sesji, np czy sa nowe prosby o dołaczenie do jednostki

        return $temp;
    }

    protected function getMagazyny(): array {
        $magazyny = $this->magazynRepo->getMagazyny( $this->jednostka?->getId() ?? 0 );
        return asArray( $magazyny );
    }   

    protected function getPojazdy(): array {
        $pojazdy = $this->pojazdRepo->getPojazdy( $this->jednostka?->getId() ?? 0 );
        return asArray( $pojazdy );
    }

    protected function getStrazacy(): array {
        $strazacy = $this->strazakRepo->getStrazacy( $this->jednostka?->getId() ?? 0 );
        return asArray( $strazacy );
    }

    protected function getStrazacyFull(): array {
        $strazacy = $this->strazakRepo->getStrazacyFull( $this->jednostka?->getId() ?? 0 );
        return asArray( $strazacy );
    }

    protected function getPojazdySkrytki(): array {
        $v = $this->pojazdLokRepo->getLokalizacje( $this->jednostka?->getId() ?? 0 );
        return asArray( $v );
    }

    #[Route('/{id}', methods: ['DELETE'] )]
    public function delete(string $id, Request $req, EntityManagerInterface $em, TokenService $tokenService): Response {
        try {
            
            /** @var Session */ $data = $this->findItem( $id, $req );
            
            if( $data == null ) {
                return $this->json( ResponseData::messages( 'Nie można usunąć' ) , 404); 
            }

            $data->setTimeValid(0);
            $data->setDateEdited( new \DateTime('now') );
            $this->repo->save( $data, true );
            
        } catch(Exception $e) {
            return $this->json( 
                ResponseData::messages( 'Operacja zakończona niepowodzeniem', $e->getMessage() ) , 
                500
            );
        }
        
        return $this->json( [] );
    }
}