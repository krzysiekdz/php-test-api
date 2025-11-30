<?php

namespace App\Controller\Finanse;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Finanse\Kontrahent;
use App\Repository\Finanse\KontrahentRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-finanse/kontrahenci')]
class KontrahenciController extends BaseController {

    use tStdController;

    public function __construct(
        KontrahentRepository $repo,        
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
        /** @var Kontrahent */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Kontrahent */ $d = $data; 
        
        return [];
    }

}

