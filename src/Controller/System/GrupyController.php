<?php

namespace App\Controller\System;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\System\Grupa;
use App\Repository\System\GrupaRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/system/grupy')]
class GrupyController extends BaseController {

    use tStdController;

    public function __construct(
        GrupaRepository $repo,        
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
        /** @var Grupa */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Grupa */ $d = $data; 
        
        return [];
    }

    

}



