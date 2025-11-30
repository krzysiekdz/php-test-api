<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Inwentarz\LokalizacjaSprzetu;
use App\Repository\Inwentarz\LokalizacjaSprzetuRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-inwentarz/lokalizacje', name: 'inwentarz_lokalizacje_')]
class LokalizacjeController extends BaseController {

    use tStdController;

    public function __construct(
        LokalizacjaSprzetuRepository $repo,        
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'r.jednostka' => $this->jednostka,
        ];

        if( isQueryParam('idparent', $req) ) $criteria['#.idparent'] = $req->query->get('idparent');

        return $criteria;
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var LokalizacjaSprzetu */ $d = $data; 
        $this->onCreateUpdate($data, $req);
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var LokalizacjaSprzetu */ $d = $data; 
        
        return [];
    }

    protected function onCreateUpdate(mixed &$data, Request $req): array {
        /** @var LokalizacjaSprzetu */ $d = $data; 
        $idparent = (int)$req->request->get('idparent', 0);
        if( $idparent ) {
            $parent = $this->repo->getLokalizacja($this->jednostka, $idparent);
            if($parent) {
                $d->setIdparent($parent);
            }
        }
        return [];
    }

}



