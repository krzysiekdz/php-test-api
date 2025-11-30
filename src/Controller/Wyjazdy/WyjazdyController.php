<?php

namespace App\Controller\Wyjazdy;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Wyjazdy\Wyjazd;
use App\Entity\Wyjazdy\WyjazdPojazd;
use App\Entity\Wyjazdy\WyjazdStrazak;
use App\Repository\Inwentarz\PojazdRepository;
use App\Repository\Strazak\StrazakRepository;
use App\Repository\System\DictRepository;
use App\Repository\System\NumeracjeRepository;
use App\Repository\Wyjazdy\WyjazdPojazdRepository;
use App\Repository\Wyjazdy\WyjazdRepository;
use App\Repository\Wyjazdy\WyjazdStrazakRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-wyjazdy/wyjazdy')]
class WyjazdyController extends BaseController {

    use tStdController;

    protected $dictFields = ['type'];

    public function __construct(
        WyjazdRepository $repo,      
        DictRepository $dictRepo,  
        protected PojazdRepository $pojazdRepo,
        protected StrazakRepository $strazakRepo,
        protected WyjazdStrazakRepository $wyjazdStrazakRepo,
        protected WyjazdPojazdRepository $wyjazdPojazdRepo,
        protected NumeracjeRepository $numeracjeRepository,
    ) {        
        $this->repo = $repo;
        $this->dictRepo = $dictRepo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'r.jednostka' => $this->jednostka,
        ];

        // if( isQueryParam('pojazd', $req) ) $criteria['r.pojazd'] = $req->query->get('pojazd');

        return $criteria;
    }

    protected function onCreateUpdateExtra(mixed &$data, Request $req): array{
         /** @var Wyjazd */ $item = $data;
        $p = $req->request->all();

        // if($item->getDateTmEnd() && $item->getDateTmStart() && ($item->getDateTmStart() > $item->getDateTmEnd())) {
        //     return ['Data rozpoczęcia nie może być większa niż data zakończenia.'];
        // }

        $pojazdUpdated = false;

        if(isset($p['wyjazd_pojazdy']) && is_array($p['wyjazd_pojazdy'])) {
            $this->updateWyjazdPojazdy($item, $p['wyjazd_pojazdy']);
            $pojazdUpdated = true;
        }

        if(isset($p['wyjazd_pojazdy_delete']) && is_array($p['wyjazd_pojazdy_delete'])) {
            $this->deleteWyjazdPojazd($item, $p['wyjazd_pojazdy_delete']);
            $pojazdUpdated = true;
        }

        if($pojazdUpdated) {
            $this->updateWyjazdStartEndTime($item);
        }

        return [];
    }

     protected function onCreate(mixed &$data, Request $req): array {
        /** @var Wyjazd */ $item = $data;
        $p = $req->request->all();

        $nr = $item->getNrWyjazdu();
        if(!$nr || strlen(trim($nr)) == 0 ) {
            $nr = $this->numeracjeRepository->nextNrWyjazdu($this->jednostka);//pobranie i zwiekszenie nr wyjazdu
            $j = $this->jednostka->getSkrot();
            if(!$j || strlen(trim($j)) == 0 ) {
                $j = strtoupper(mb_substr($this->jednostka->getMiejscowosc(), 0, 3));
            }
            $nr_inwent = 'WYJ/' . $j . '/' .$nr;
            $item->setNrWyjazdu($nr_inwent);
        }
        return [];
    }

    // protected function afterCreate(mixed &$data, Request $req): array {
    //     /** @var Wyjazd */ $item = $data;
    //     $this->afterCreateUpdate($data, $req);
    //     return [];
    // }

    // protected function afterUpdate(mixed &$data, Request $req): array {
    //     /** @var Wyjazd */ $item = $data;
    //     $this->afterCreateUpdate($data, $req);
    //     return [];
    // }

    // protected function afterCreateUpdate(mixed &$data, Request $req): array {
    //     /** @var Wyjazd */ $item = $data;
    //     $p = $req->request->all();

    //     if(isset($p['wyjazd_pojazdy']) && is_array($p['wyjazd_pojazdy'])) {
    //         $this->updateWyjazdPojazdy($item, $p['wyjazd_pojazdy']);
    //     }
        
    //     return [];
    // }

    protected function updateWyjazdPojazdy(Wyjazd &$item, array $data): void {
        foreach($data as $d) {
            $id = 0;
            if(isset($d['id'])) $id = (int)$d['id'] ?? 0;
            if($id == 0) { //dodawanie
                $pojazd_id = 0;
                if(isset($d['pojazd_id'])) $pojazd_id = (int)$d['pojazd_id'] ?? 0;
                $pojazd = $this->pojazdRepo->getPojazd( $this->jednostka, $pojazd_id );
                if(!$pojazd) continue;

                $wp = new WyjazdPojazd();
                $wp->createModel( $d );
                $wp->setUserCreated( $this->user );
                $wp->setPojazd( $pojazd );
                $item->addPojazdy($wp);
                // $wp->setWyjazd( $item );

                $this->updateStanLicznika($pojazd, $d);

                if(isset($d['pojazd_strazacy']) && is_array($d['pojazd_strazacy'])) {
                    $this->updateWyjazdPojazdStrazacy($item, $wp, $d['pojazd_strazacy']);
                }
            }
            else { //edycja
                $wp = $item->findWyjazdPojazd( $id );
                if($wp) {
                    $this->updateStanLicznika($wp->getPojazd(), $d, $wp->getLicznikEnd());
                    $wp->updateModel( $d );
                    $wp->setUserEdited( $this->user );

                    if(isset($d['pojazd_strazacy']) && is_array($d['pojazd_strazacy'])) {
                        $this->updateWyjazdPojazdStrazacy($item, $wp, $d['pojazd_strazacy']);
                    }

                    if(isset($d['pojazd_strazacy_delete']) && is_array($d['pojazd_strazacy_delete'])) {
                        $this->deleteWyjazdPojazdStrazacy($wp, $d['pojazd_strazacy_delete']);
                    }
                }
            }
        }

    }


    protected function updateStanLicznika($pojazd, array $d, $oldLicznik = 0): void {
        $licznik_start = 0; 
        $licznik_end = 0;
        if(isset($d['licznik_start'])) $licznik_start = (int)$d['licznik_start'] ?? 0;
        if(isset($d['licznik_end'])) $licznik_end = (int)$d['licznik_end'] ?? 0;
        if($licznik_end > 0 && $licznik_end >= $licznik_start) {
            if($pojazd->getStanLicznika() == $licznik_start) {
                $pojazd->setStanLicznika( $licznik_end );
                $this->pojazdRepo->save( $pojazd, true );
            }
            else if ($oldLicznik > 0 && $pojazd->getStanLicznika() == $oldLicznik) {
                $pojazd->setStanLicznika( $licznik_end );
                $this->pojazdRepo->save( $pojazd, true );
            }
        }
    }

     protected function updateWyjazdPojazdStrazacy(Wyjazd &$item, WyjazdPojazd &$wp, array $data): void {
        foreach($data as $d) {
            $id = 0;
            if(isset($d['id'])) $id = (int)$d['id'] ?? 0;
            if($id == 0) { //dodawanie
                $strazak_id = 0;
                if(isset($d['strazak_id'])) $strazak_id = (int)$d['strazak_id'] ?? 0;
                $strazak = $this->strazakRepo->getStrazak( $this->jednostka, $strazak_id );
                if(!$strazak) continue;

                $ws = new WyjazdStrazak();
                $ws->createModel( $d );
                $ws->setUserCreated( $this->user );
                $ws->setWyjazd( $item );
                $ws->setStrazak($strazak);
                
                $wp->addStrazacy($ws);
                // $ws->setWyjazdPojazd( $wp );
            }
            else { //edycja
                $ws = $wp->findWyjazdStrazak( $id );
                if($ws) {
                    $ws->updateModel( $d );
                    $ws->setUserEdited( $this->user );
                }
            }
        }
    }

    protected function deleteWyjazdPojazdStrazacy(WyjazdPojazd &$wp, array $data): void {
        $deleted = false;
        foreach($data as $id) {
            $id = (int)$id ?? 0;
            if($id == 0) continue;
            $ws = $wp->findWyjazdStrazak( $id );
            if($ws) {
                $wp->removeStrazacy( $ws );
                $deleted = true;
            }
        }

        // If any WyjazdStrazak entities were deleted, refresh the WyjazdPojazd entity
        // to ensure the strazacy collection reflects the current database state
        if($deleted) {
            $this->repo->flush(); // Ensure deletions are persisted
            $this->repo->refresh($wp); // Refresh to reload collections
        }
    }

     protected function deleteWyjazdPojazd(Wyjazd &$item, array $data): void {
        $deleted = false;
        foreach($data as $id) {
            $id = (int)$id ?? 0;
            if($id == 0) continue;
            $wp = $item->findWyjazdPojazd( $id );
            if($wp) {
                $item->removePojazdy( $wp );
                $deleted = true;
            }
        }

        if($deleted) {
            $this->repo->flush(); // Ensure deletions are persisted
            $this->repo->refresh($item); // Refresh to reload collections
        }
    }

    protected function updateWyjazdStartEndTime(Wyjazd &$item): void {
        foreach($item->getPojazdy() as $wp) {
            if($wp->getDateTmWyjazd()) {
                if(!$item->getDateTmStart() || $wp->getDateTmWyjazd() < $item->getDateTmStart()) {
                    $item->setDateTmStart( $wp->getDateTmWyjazd() );
                }
            }
            if($wp->getDateTmPowrotBaza()) {
                if(!$item->getDateTmEnd() || $wp->getDateTmPowrotBaza() > $item->getDateTmEnd()) {
                    $item->setDateTmEnd( $wp->getDateTmPowrotBaza() );
                }
            }
        }
    }


}

