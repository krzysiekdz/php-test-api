<?php

namespace App\Controller\Dokumenty;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Dokumenty\Dokument;
use App\Repository\Dokumenty\DokumentRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-dokumenty/dokumenty')]
class DokumentyController extends BaseController {

    use tStdController;

    public function __construct(
        DokumentRepository $repo,        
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

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var Dokument */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Dokument */ $d = $data; 
        
        return [];
    }

    

}



