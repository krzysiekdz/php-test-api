<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Entity\Inwentarz\PojazdSprzet;
use App\Repository\Inwentarz\PojazdSprzetRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-inwentarz/pojazd-sprzet')]
class PojazdSprzetController extends BaseController {

    use tSprzetRelController;

    public function __construct(
        PojazdSprzetRepository $repo,        
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'p.jednostka' => $this->jednostka,
        ];

        if( isQueryParam('pojazd', $req) ) $criteria['r.pojazd'] = $req->query->get('pojazd');
        if( isQueryParam('sprzet', $req) ) $criteria['r.sprzet'] = $req->query->get('sprzet');

        return $criteria;
    }

    //TODO: afterCreate oraz afterUpdate - wpis do historii odnosnie przesuniec magazynowych

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var PojazdSprzet */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var PojazdSprzet */ $d = $data; 
        $p = $req->request->all();
        
        return [];
    }

    

}

