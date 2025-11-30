<?php

namespace App\Controller\Wyjazdy;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Wyjazdy\WyjazdStrazak;
use App\Repository\Strazak\StrazakRepository;
use App\Repository\Wyjazdy\WyjazdRepository;
use App\Repository\Wyjazdy\WyjazdStrazakRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-wyjazdy/wyjazd-strazak')]
class WyjazdStrazakController extends BaseController {

    use tStdController;

    public function __construct(
        protected WyjazdStrazakRepository $wsRepo,
        protected StrazakRepository $strazakRepo,
        protected WyjazdRepository $wyjazdRepo,            
    ) {        
        $this->repo = $wsRepo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'w.jednostka' => $this->jednostka,
        ];

        if( isQueryParam('wyjazd', $req) ) $criteria['r.wyjazd'] = $req->query->get('wyjazd');

        return $criteria;
    }

    
    protected function onUpdate(mixed &$data, Request $req): array {
        /** @var WyjazdStrazak */ $d = $data; 
        if($d->getDateTmStart() > $d->getDateTmEnd()) {
            return ['Data rozpoczęcia nie może być większa niż data zakończenia.'];
        }
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var WyjazdStrazak */ $d = $data;
        $p = $req->request->all();

        if( $this->isTest($req) ) { return []; }

        if( $this->isMultiSave($req) ) {
            $this->przypiszStrazakow($p['wyjazd_strazak']);
        } 
        
        return [];
    }

    protected function przypiszStrazakow(array $params) {
        $ctr = 0;
        foreach( $params as $p ) {
            //strażak
            $st = $this->strazakRepo->getStrazak($this->jednostka, (int)$p['strazak_id']);
            if(!$st) continue; //nie ma takiego strazaka

            //wyjazd
            $w = $this->wyjazdRepo->getWyjazd($this->jednostka, (int)$p['wyjazd_id']);
            if(!$w) continue; //nie ma takiego wyjazdu

            //czy strażak już jest przypisany do tego wyjazdu
            $ws = $this->wsRepo->getOneBy($w, $st);
            if($ws) continue; //strażak już jest przypisany

            $date_start = new \DateTime( $p['date_tm_start'] );
            $date_end = new \DateTime( $p['date_tm_end'] );

            if( $p['date_tm_end'] && ($date_start > $date_end) ) continue;

            //dane prawidlowe, mozna zapisywac... 

            $item =  WyjazdStrazak::create([
                'user' => $this->user, 'strazak' => $st, 'wyjazd' => $w, 'date_tm_start' => $date_start, 'date_tm_end' => $date_end,
            ]);
            $this->repo->save($item);

            $ctr++;
        }

        if($ctr > 0) {
            $this->repo->flush(); //zapisanie przypisan wyjazd-strazak
        }
    }

    

}

