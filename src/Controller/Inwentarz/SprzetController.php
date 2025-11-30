<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Entity\Inwentarz\MagazynSprzet;
use App\Entity\Inwentarz\PojazdSprzet;
use App\Entity\Inwentarz\Sprzet;
use App\Repository\Inwentarz\MagazynRepository;
use App\Repository\Inwentarz\MagazynSprzetRepository;
use App\Repository\Inwentarz\PojazdRepository;
use App\Repository\Inwentarz\PojazdSprzetRepository;
use App\Repository\System\DictRepository;
use App\Repository\Inwentarz\SprzetRepository;
use App\Repository\Strazak\StrazakRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\asArray;
use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-inwentarz/sprzet')]
class SprzetController extends BaseController {

    protected $dictFields = ['kategoria', 'jm'];

    public function __construct(
        SprzetRepository $repo,
        DictRepository $dictRepo,
        protected MagazynRepository $magazynRepo,
        protected StrazakRepository $strazakRepo,
        protected  PojazdRepository $pojazdRepo,
        protected MagazynSprzetRepository $msr,
        protected PojazdSprzetRepository $psr,
    ) {        
        $this->repo = $repo;
        $this->dictRepo = $dictRepo;
    }

    protected function checkPermissions(string $action, mixed &$data, Request $req): array {
        /** @var Sprzet */ $d = $data;  
        if( $this->user->isSuperAdmin() ) return [];

        if( !$this->session->getIsActiveLicense() ) return ['Licencja nieaktywna!']; 

        if( $action == 'list' ) { 
            if( $this->user->isNadzorca() || ( $this->strazak?->isAdmin() ) ) {
                return []; 
            }
            return ['Brak uprawnień']; //zwykły strazak nie moze listować
        }

        if( $action == 'create' ) {
            if( $this->strazak?->isAdmin() ) return [];
            return ['Brak uprawnień'];
        }

        //sprawdzenie, ze rekord na jakim chcemy operowac, nalezy do jednostki, do jakiej jestesmy zalogowani
        if( !$d->czyNalezyDoJednostki( $this->jednostka ) ) return ['Nieprawidłowa Jednostka OSP'];

        if( $action == 'get' ) { 
            if( $this->user->isNadzorca() || $this->strazak?->isAdmin() ) return [];
            // else if ( $this->belongsToStrazak( $d ) )  return [];
            return ['Brak uprawnień']; 
        }

        if( $action == 'update' ) {
            if( $this->strazak?->isAdmin() ) return [];
            return ['Brak uprawnień']; 
        }

        if( $action == 'delete' ) {
            if( $this->strazak?->isAdmin() ) return [];
            return ['Brak uprawnień'];
        }

        return ['Brak uprawnień'];
    }


    protected function passListCriteria(Request $req): array {
        $criteria = [
            'jednostka' => $this->jednostka ,
        ];

        //z filtrów poniżej tylko jeden może być ustawiony, dlatego sekcja if else
        if( isQueryParam('magazyn', $req) ) $criteria['#.magazyn'] = $req->query->get('magazyn');
        else if( isQueryParam('pojazd', $req) ) $criteria['#.pojazd'] = $req->query->get('pojazd');
        else if( isQueryParam('strazak', $req) ) $criteria['#.strazak'] = $req->query->get('strazak');
        
        if( isQueryParam('kategoria', $req) ) $criteria['r.kategoria'] = $req->query->get('kategoria');
        if( isQueryParam('non_zero', $req) ) $criteria['#.non_zero'] = $req->query->get('non_zero') == 'true' ? true:false;

        return $criteria;
    }


    protected function onListData(mixed &$data, Request $req): mixed {
        $res = [];
        $res[0] = [];
        $res[1] = $data[1];//count

        $items = &$data[0];
        $ms = $ps = $ss = $std = false;
        if(isQueryParam('magazyn', $req)) { $ms = true; }
        else if(isQueryParam('pojazd', $req)) { $ps = true; }
        else if(isQueryParam('strazak', $req)) { $ss = true; }
        else { $std = true; }

        //TODO: nalezy poprawic tak jak w strazak sprzet
        if( $std ) {
            $res[0] = $data[0];
        }
        else {
            for( $i = 0; $i < count($items); $i += 2) {
                /** @var Sprzet */ $sp = $items[$i];
                $item = $items[$i+1];
                if( $ms ) $sp->setMagazyn($item);
                else if( $ps ) $sp->setPojazd($item);
                else if( $ss ) $sp->setStrazak($item);
                $res[0][] = $sp;
            }
        }
        
        return $res;
    }
    
    protected function onListExtra(Request $req): mixed {
        return [
            'magazyny' => $this->getMagazyny(),
            'pojazdy' => $this->getPojazdy(),
            'strazacy' => $this->getStrazacy(),
        ];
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

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var Sprzet */ $sprzet = $data;
        $sprzet->setWartoscB( $sprzet->getIlosc() * $sprzet->getCenaB() );
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Sprzet */ $sprzet = $data;
        $p = $req->request->all();
        $this->dodajDoMagazynow($p, $sprzet);
        $this->dodajDoPojazdow($p, $sprzet);
        return [];
    }

    protected function dodajDoMagazynow(array $params, Sprzet $sprzet) {
        foreach( $params['magazyny'] as $p ) {
            $q = (float)$p['ilosc'];
            if( $q <= 0 ) continue;
            $m = $this->magazynRepo->getMagazyn($this->jednostka, (int)$p['id']);
            if(!$m) continue;

            $item = new MagazynSprzet();
            $item->initDefaults();
            $item->setUserCreated($this->user);
            $item->setSprzet($sprzet);
            $item->setMagazyn($m);
            $item->setIlosc($q);
            $item->setWartoscB( $q * $sprzet->getCenaB() );

            $this->msr->save($item);
        }

        $this->msr->flush();
    }

    protected function dodajDoPojazdow(array $params, Sprzet $sprzet) {
        foreach( $params['pojazdy'] as $p ) {
            $q = (float)$p['ilosc'];
            if( $q <= 0 ) continue;
            $pojazd = $this->pojazdRepo->getPojazd($this->jednostka, (int)$p['id']);
            if(!$pojazd) continue;

            $item = new PojazdSprzet();
            $item->initDefaults();
            $item->setUserCreated($this->user);
            $item->setSprzet($sprzet);
            $item->setMagazyn($this->magazyn);
            $item->setPojazd($pojazd);
            $item->setIlosc($q);
            $item->setWartoscB( $q * $sprzet->getCenaB() );

            $this->psr->save($item);
        }

        $this->psr->flush();
    }

}

