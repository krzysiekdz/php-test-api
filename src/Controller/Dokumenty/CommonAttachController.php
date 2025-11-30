<?php

namespace App\Controller\Dokumenty;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Dokumenty\CommonAttach;
use App\Repository\Dokumenty\CommonAttachRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-dokumenty/common-attach')]
class CommonAttachController extends BaseController {

    use tStdController;

    public function __construct(
        CommonAttachRepository $repo,        
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
        ];

        // if( isQueryParam('pojazd', $req) ) $criteria['r.pojazd'] = $req->query->get('pojazd');

        return $criteria;
    }


    protected function onCreate(mixed &$data, Request $req): array {
        /** @var CommonAttach */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var CommonAttach */ $d = $data; 
        
        return [];
    }

    

}



