<?php

namespace App\Controller\Finanse;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Finanse\SkladkaInfo;
use App\Entity\Strazak\Strazak;
use App\Repository\Finanse\SkladkaInfoRepository;
use App\Repository\Strazak\StrazakRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-finanse/skladki-info')]
class SkladkiInfoController extends BaseController {

    use tStdController;

    protected $dictFields = [];

    public function __construct(
        SkladkaInfoRepository $repo,    
        protected StrazakRepository $strazakRepo,    
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'r.jednostka' => $this->jednostka,
        ];

        // if( isQueryParam('strazak', $req) ) $criteria['r.strazak'] = $req->query->get('strazak');

        return $criteria;
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var SkladkaInfo */ $d = $data; 
        $d->setJednostka($this->jednostka); 
        return [];

    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var SkladkaInfo */ $d = $data; 
        
        return [];
    }

}

