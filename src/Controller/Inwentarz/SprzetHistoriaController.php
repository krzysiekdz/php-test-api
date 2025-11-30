<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Inwentarz\InwentarzHistoria;
use App\Repository\Inwentarz\InwentarzHistoriaRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-inwentarz/sprzet-historia')]
class SprzetHistoriaController extends BaseController {

    use tStdController;

    public function __construct(
        InwentarzHistoriaRepository $repo,        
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
        /** @var InwentarzHistoria */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var InwentarzHistoria */ $d = $data; 
        
        return [];
    }

    

}



