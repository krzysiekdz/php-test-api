<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Entity\Inwentarz\MagazynSprzet;
use App\Repository\Inwentarz\MagazynSprzetRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-inwentarz/magazyn-sprzet')]
class MagazynSprzetController extends BaseController {

    use tSprzetRelController;

    public function __construct(
        MagazynSprzetRepository $repo,        
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'm.jednostka' => $this->jednostka,
        ];

        if( isQueryParam('magazyn', $req) ) $criteria['r.magazyn'] = $req->query->get('magazyn');
        if( isQueryParam('sprzet', $req) ) $criteria['r.sprzet'] = $req->query->get('sprzet');
        if( isQueryParam('kategoria', $req) ) $criteria['sp.kategoria'] = $req->query->get('kategoria');
        if( isQueryParam('non_zero', $req) ) $criteria['#.non_zero'] = $req->query->get('non_zero') == 'true' ? true:false;

        return $criteria;
    }

    //TODO: afterCreate oraz afterUpdate - wpis do historii odnosnie przesuniec magazynowych

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var MagazynSprzet */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var MagazynSprzet */ $d = $data; 
        $p = $req->request->all();
        
        return [];
    }

    

}

