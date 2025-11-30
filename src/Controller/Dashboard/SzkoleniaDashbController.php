<?php

namespace App\Controller\Dashboard;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Repository\Dashboard\SzkolenieDashbRepo;
use App\Repository\Strazak\SzkolenieRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/dashboard/szkolenia')]
class SzkoleniaDashbController extends BaseController {

    use tStdController;

    public function __construct(
        protected SzkolenieDashbRepo $szkolenieRepo,        
    ) {      
        $this->repo = $szkolenieRepo;  
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            's.jednostka' => $this->jednostka ,
        ];

        if( isQueryParam('status', $req) ) $criteria['status'] = $req->query->get('status');

        return $criteria;
    }

}

