<?php

namespace App\Controller\Zawody;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Zawody\ZawodyStrazak;
use App\Repository\Zawody\ZawodyStrazakRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-zawody/zawody-strazak')]
class ZawodyStrazakController extends BaseController {

    use tStdController;

    public function __construct(
        ZawodyStrazakRepository $repo,        
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'z.jednostka' => $this->jednostka,
        ];

        // if( isQueryParam('pojazd', $req) ) $criteria['r.pojazd'] = $req->query->get('pojazd');

        return $criteria;
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var ZawodyStrazak */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var ZawodyStrazak */ $d = $data; 
        
        return [];
    }

    

}

