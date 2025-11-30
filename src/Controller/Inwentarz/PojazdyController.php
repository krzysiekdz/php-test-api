<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Controller\tStdController;
use App\Entity\Inwentarz\Pojazd;
use App\Entity\Inwentarz\Sprzet;
use App\Repository\Inwentarz\PojazdRepository;
use App\Repository\Inwentarz\SprzetAttachRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\isQueryParam;

#[Route(path: 'v1/mod-inwentarz/pojazdy')]
class PojazdyController extends BaseController {

    use tStdController;

    public function __construct(
        PojazdRepository $repo,        
        protected SprzetAttachRepository $attachRepo,
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'r.jednostka' => $this->jednostka,
        ];

        if( isQueryParam('has_equip', $req) ) $criteria['#.has_equip'] = $req->query->get('has_equip');

        return $criteria;
    }

    protected function onCreate(mixed &$data, Request $req): array {
        /** @var Pojazd */ $d = $data; 
        return [];
    }

    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var Pojazd */ $d = $data; 
        
        return [];
    }

    protected function getSprzetImg(mixed &$data)
    {
        /** @var Pojazd */ $p = $data; 
        if($p->getSprzetRel() != null) { 
            /** @var Sprzet */ $sp = $p->getSprzetRel();
            $originalUrl = $this->attachRepo->getSprzetMainImgUrl($sp, 0);
            $thumbUrl = $this->attachRepo->getSprzetMainImgUrl($sp, 1);
            $sp->setImgUrl($originalUrl);
            $sp->setImgUrlThumb($thumbUrl);
        }
        
    }

    protected function onGet(mixed &$data, Request $req): array
    {
        $this->getSprzetImg($data);
        return [];
    }

    protected function onListItem(mixed &$data, Request $req): void
    {
        $this->getSprzetImg($data);
    }

    

}



