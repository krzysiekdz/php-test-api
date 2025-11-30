<?php

namespace App\Controller\Finanse;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Finanse\FakturaPozycja;
use App\Repository\Finanse\FakturaPozycjaRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-finanse/faktura-pozycje')]
class FakturaPozycjeController extends BaseController {

    use tStdController;

    public function __construct(
        FakturaPozycjaRepository $repo,        
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'f.jednostka' => $this->jednostka,
        ];

        // if( isQueryParam('pojazd', $req) ) $criteria['r.pojazd'] = $req->query->get('pojazd');

        return $criteria;
    }

    protected function onCreateUpdateExtra(mixed &$data, Request $req): array{
        /** @var FakturaPozycja */ $d = $data; 
        return [];
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var FakturaPozycja */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var FakturaPozycja */ $d = $data; 
        
        return [];
    }

}

