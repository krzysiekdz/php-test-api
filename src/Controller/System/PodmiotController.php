<?php

namespace App\Controller\System;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\System\Podmiot;
use App\Repository\System\PodmiotRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/system/podmioty')]
class PodmiotController extends BaseController {

    use tStdController;

    public function __construct(
        PodmiotRepository $repo,
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'r.jednostka' => $this->jednostka,
        ];

        if( isQueryParam('type', $req) ) $criteria['r.type'] = $req->query->get('type');

        return $criteria;
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var Podmiot */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Podmiot */ $d = $data; 
        
        return [];
    }

    

}



