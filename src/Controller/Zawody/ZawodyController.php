<?php

namespace App\Controller\Zawody;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Zawody\Zawody;
use App\Repository\Zawody\ZawodyRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-zawody/zawody')]
class ZawodyController extends BaseController {

    use tStdController;

    public function __construct(
        ZawodyRepository $repo,        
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
        /** @var Zawody */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Zawody */ $d = $data; 
        
        return [];
    }

    

}

