<?php

namespace App\Controller\Wyjazdy;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Wyjazdy\WyjazdPojazd;
use App\Repository\Wyjazdy\WyjazdPojazdRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-wyjazdy/wyjazd-pojazd')]
class WyjazdPojazdController extends BaseController {

    use tStdController;

    public function __construct(
        WyjazdPojazdRepository $repo,        
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'w.jednostka' => $this->jednostka,
        ];

        // if( isQueryParam('pojazd', $req) ) $criteria['r.pojazd'] = $req->query->get('pojazd');

        return $criteria;
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var WyjazdPojazd */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var WyjazdPojazd */ $d = $data; 
        
        return [];
    }

    

}

