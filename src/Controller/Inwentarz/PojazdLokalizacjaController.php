<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Inwentarz\PojazdLokalizacja;
use App\Repository\Inwentarz\InwentarzHistoriaRepository;
use App\Repository\Inwentarz\PojazdLokalizacjaRepository;
use App\Repository\Inwentarz\PojazdSprzetRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-inwentarz/pojazd-lokalizacja')]
class PojazdLokalizacjaController extends BaseController {

    use tStdController;

    public function __construct(
        PojazdLokalizacjaRepository $repo,    
        protected InwentarzHistoriaRepository $historiaRepo,   
        protected PojazdSprzetRepository $pojazdSprzetRepo,   
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'r.jednostka' => $this->jednostka,
        ];

        // if( isQueryParam('pojazd', $req) ) $criteria['r.pojazd'] = $req->query->get('pojazd');

        return $criteria;
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var PojazdLokalizacja */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var PojazdLokalizacja */ $d = $data; 
        
        return [];
    }

    protected function onDelete(mixed &$data, Request $req): array { 
        /** @var PojazdLokalizacja */ $item = $data;

        //sprawdzenie czy mozna ususnac - czy sa przypisania
        $rel = $this->pojazdSprzetRepo->getLokalizacjaRelations($item);
        if($rel) {
            return ['Nie można usunąć! Do tej skrytki jest już przypisany jakiś sprzęt.'];
        }

        //usuwanie historii przypisań sprzetu do lokalizacji
        $res = $this->historiaRepo->findBy(['pojazd_lok_src' => $item, 'jednostka' => $this->jednostka]);
        if($res) {
            foreach($res as $r) {
                $this->historiaRepo->remove($r);
            }
            $this->historiaRepo->flush();
        }
        $res = $this->historiaRepo->findBy(['pojazd_lok_dst' => $item, 'jednostka' => $this->jednostka]);
        if($res) {
            foreach($res as $r) {
                $this->historiaRepo->remove($r);
            }
            $this->historiaRepo->flush();
        }

        return []; 
    }


    

}



