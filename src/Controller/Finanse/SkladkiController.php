<?php

namespace App\Controller\Finanse;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Finanse\Skladka;
use App\Entity\Strazak\Strazak;
use App\Repository\Finanse\SkladkaRepository;
use App\Repository\Strazak\StrazakRepository;
use App\Repository\System\DictRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-finanse/skladki')]
class SkladkiController extends BaseController {

    use tStdController;

    protected $dictFields = ['type'];

    public function __construct(
        SkladkaRepository $repo,    
        DictRepository $dictRepo,
        protected StrazakRepository $strazakRepo,    
    ) {        
        $this->repo = $repo;
        $this->dictRepo = $dictRepo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'r.jednostka' => $this->jednostka,
        ];

        if( isQueryParam('strazak', $req) ) $criteria['r.strazak'] = $req->query->get('strazak');
        if( isQueryParam('status', $req) ) $criteria['r.status'] = $req->query->get('status');

        return $criteria;
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var Skladka */ $d = $data; 

        $strazak_id = $req->request->get('strazak');
        /**@var Strazak */ $strazak = $this->strazakRepo->getStrazak($this->jednostka, $strazak_id);
        if( !$strazak ) { return ['Nie ma takiego strażaka!']; }

        $d->setStrazak($strazak);
        $d->setJednostka($this->jednostka); //jednostka nie powinna być ustawiana tutaj - wystarczy strazak - potem poprawić
        return [];

    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Skladka */ $d = $data; 
        
        return [];
    }

}

