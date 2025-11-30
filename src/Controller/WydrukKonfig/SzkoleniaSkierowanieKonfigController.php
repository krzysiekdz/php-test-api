<?php

namespace App\Controller\WydrukKonfig;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\WydrukKonfig\SzkolenieSkierowanieKonfig;
use App\Repository\WydrukKonfig\SzkolenieSkierowanieKonfigRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-wydruk-konfig/szkolenia-skierowanie')]
class SzkoleniaSkierowanieKonfigController extends BaseController {

    use tStdController;

    public function __construct(
        SzkolenieSkierowanieKonfigRepository $repo,        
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

    protected function onCreateUpdateExtra(mixed &$data, Request $req): array {
        /** @var SzkolenieSkierowanieKonfig */ $d = $data;  
        return [];
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var SzkolenieSkierowanieKonfig */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var SzkolenieSkierowanieKonfig */ $d = $data; 
        
        return [];
    }

}

