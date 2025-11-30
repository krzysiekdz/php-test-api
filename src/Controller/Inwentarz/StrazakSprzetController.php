<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Entity\Inwentarz\InwentarzHistoria;
use App\Entity\Inwentarz\MagazynSprzet;
use App\Entity\Inwentarz\StrazakSprzet;
use App\Repository\Inwentarz\InwentarzHistoriaRepository;
use App\Repository\Inwentarz\MagazynRepository;
use App\Repository\Inwentarz\MagazynSprzetRepository;
use App\Repository\Inwentarz\SprzetRepository;
use App\Repository\Inwentarz\StrazakSprzetRepository;
use App\Repository\Strazak\StrazakRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;
use function App\Util\isReqParam;

#[Route(path: 'v1/mod-inwentarz/strazak-sprzet')]
class StrazakSprzetController extends BaseController {

    use tSprzetRelController;

    public function __construct(
        StrazakSprzetRepository $repo,    
        protected MagazynRepository $magazynRepo,
        protected StrazakRepository $strazakRepo,    
        protected SprzetRepository $sprzetRepo,
        protected MagazynSprzetRepository $msr,
        protected InwentarzHistoriaRepository $historiaRepo,
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            's.jednostka' => $this->jednostka,
        ];

        if( isQueryParam('strazak', $req) ) $criteria['r.strazak'] = $req->query->get('strazak');
        if( isQueryParam('sprzet', $req) ) $criteria['r.sprzet'] = $req->query->get('sprzet');

        return $criteria;
    }

    protected function onListData(mixed &$data, Request $req): mixed {
        $res = [];
        $res[0] = [];
        $res[1] = $data[1];//count

        $items = &$data[0];
        for( $i = 0; $i < count($items); $i++) {
            $ss = $items[$i]; 
            if($ss instanceof StrazakSprzet) {
                $res[0][] = $ss;
            }
        }

        for( $i = 0; $i < count($res[0]); $i++) {
            /** @var StrazakSprzet*/ $ss = $res[0][$i];
            for($j = 0; $j < count($items); $j++) {
                if($items[$j] instanceof MagazynSprzet ) {
                    /** @var MagazynSprzet*/ $ms = $items[$j];
                    if( $ms->getSprzet() == $ss->getSprzet() && $ms->getMagazyn() == $ss->getMagazyn() ) {
                        $ss->setMagazynSprzet($ms);
                        break;
                    }
                }
            }
        }
        
        
        return $res;
    }

    //TODO: afterCreate oraz afterUpdate - wpis do historii odnosnie przesuniec magazynowych

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var StrazakSprzet */ $d = $data; 
        return [];
    }

    protected function onUpdate(mixed &$data, Request $req): array {
        /** @var StrazakSprzet */ $d = $data; 
        $o = $this->objBeforeUpdate;
        $qty =  $d->getIlosc() - $o['ilosc'];
        if( $qty == 0 ) { return []; } //nie zmieniono ilosci

        $ms = $this->msr->getOneBy( $d->getMagazyn(), $d->getSprzet() );
        if( !$ms ) { return []; } //jeśli nie ma wpisu w magazynie, to nie mozna zmieniac ilosci

        if( $qty > 0 ) { //zwiekszenie ilosci 
            if( $ms->getIlosc() < $qty ) { $qty = $ms->getIlosc(); }
            $ms->subIlosc($qty);
            $d->setIlosc( $o['ilosc'] + $qty );
            $historia = InwentarzHistoria::create([
                'user' => $this->user, 'jednostka' => $this->jednostka, 'sprzet' => $d->getSprzet(), 
                'type' => 313, 'magazyn_src' => $d->getMagazyn(), 'strazak_dst' => $d->getStrazak(), 
                'ilosc' => $qty, 'uwagi' => $d->getUwagi(),
            ]);
            $this->historiaRepo->save($historia);
        }
        else {//zmniejszenie ilosci
            $qty = abs($qty);
            if( $o['ilosc'] < $qty ) { $qty = $o['ilosc']; }
            $ms->addIlosc($qty);
            $d->setIlosc( $o['ilosc'] - $qty );
            $historia = InwentarzHistoria::create([
                'user' => $this->user, 'jednostka' => $this->jednostka, 'sprzet' => $d->getSprzet(), 
                'type' => 331, 'magazyn_dst' => $d->getMagazyn(), 'strazak_src' => $d->getStrazak(), 
                'ilosc' => $qty, 'uwagi' => $d->getUwagi(),
            ]);
            $this->historiaRepo->save($historia);
        }

        $this->msr->save($ms, true);
        $this->historiaRepo->flush();
        return [];
    }

    /*

    */
    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var StrazakSprzet */ $d = $data; 
        $p = $req->request->all();

        if( $this->isTest($req) ) { return []; }

        if( isReqParam($this->param_multi_save, $req) ) {
            $this->przypiszWyposazenie($p['wyposazenie']);
        } 
        
        return [];
    }


    protected function przypiszWyposazenie(array $params) {
        $ctr = 0;
        foreach( $params as $p ) {
            //ilośc
            $q = (float)$p['ilosc'];
            if( $q <= 0 ) continue; 

            //magazyn
            $m = $this->magazynRepo->getMagazyn($this->jednostka, (int)$p['magazyn_id']);
            if(!$m) continue;

            //sprzet
            $sp = $this->sprzetRepo->getSprzet($this->jednostka, (int)$p['sprzet_id']);
            if(!$sp) continue;

            //strażak
            $st = $this->strazakRepo->getStrazak($this->jednostka, (int)$p['strazak_id']);
            if(!$st) continue;

            //uwagi
            $u = $p['uwagi'];

            //sprawdzenie, czy taka ilosc dostepna; odjecie na stanie przypisywanej ilosci
            $ms = $this->msr->getOneBy($m, $sp);
            if(!$ms) continue;
            if( $ms->getIlosc() < $q ) {
                $q = $ms->getIlosc();
                if( $q <= 0) continue;
            }

            //dane prawidlowe, mozna zapisywac... 

            $ms->subIlosc($q);
            $this->msr->save($ms);

            $item =  StrazakSprzet::create([
                'user' => $this->user, 'strazak' => $st, 'sprzet' => $sp, 'magazyn' => $m, 'ilosc' => $q, 'uwagi' => $u,
                'wartosc_b' => $q * $sp->getCenaB(),
            ]);
            $this->repo->save($item);

            //zapisanie w historii
            $historia = InwentarzHistoria::create([
                'user' => $this->user, 'jednostka' => $this->jednostka, 'sprzet' => $sp, 
                'type' => 313, 'magazyn_src' => $m, 'strazak_dst' => $st, 'ilosc' => $q, 'uwagi' => $u,
            ]);
            $this->historiaRepo->save($historia);

            $ctr++;
        }

        if($ctr > 0) {
            $this->repo->flush(); //zapisanie przypisan strazak-sprzet
            $this->msr->flush(); //zapisanie stanow magazynowych
            $this->historiaRepo->flush(); //zapisanie historii
        }
    }




}

