<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Inwentarz\Magazyn;
use App\Repository\Inwentarz\InwentarzHistoriaRepository;
use App\Repository\Inwentarz\MagazynRepository;
use App\Repository\Inwentarz\MagazynSprzetRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-inwentarz/magazyny')]
class MagazynyController extends BaseController {

    use tStdController;

    public function __construct(
        MagazynRepository $repo,      
        protected InwentarzHistoriaRepository $historiaRepo, 
        protected MagazynSprzetRepository $magazynSprzetRepo,     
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
        /** @var Magazyn */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Magazyn */ $d = $data; 
        
        return [];
    }

    protected function onDelete(mixed &$data, Request $req): array { 
        /** @var Magazyn */ $item = $data;

        //sprawdzenie czy mozna ususnac - czy sa przypisania
        $rel = $this->magazynSprzetRepo->getStockRelations($item);
        if($rel) {
            return ['Nie można usunąć! Do tego pomieszczenia jest już przypisany jakiś sprzęt.'];
        }

        //usuwanie historii przypisań sprzetu do pomieszczenia
        $res = $this->historiaRepo->findBy(['magazyn_src' => $item, 'jednostka' => $this->jednostka]);
        if($res) {
            foreach($res as $r) {
                $this->historiaRepo->remove($r);
            }
            $this->historiaRepo->flush();
        }
        $res = $this->historiaRepo->findBy(['magazyn_dst' => $item, 'jednostka' => $this->jednostka]);
        if($res) {
            foreach($res as $r) {
                $this->historiaRepo->remove($r);
            }
            $this->historiaRepo->flush();
        }

        return []; 
    }

    

}



