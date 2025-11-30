<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Entity\Inwentarz\Params\SprzetKategorie;
use App\Entity\Inwentarz\Sprzet;
use App\Entity\Inwentarz\StrazakSprzet;
use App\Entity\Inwentarz\TerminSprzet;
use App\Entity\Strazak\Strazak;
use App\Repository\Inwentarz\SprzetAttachRepository;
use App\Repository\Inwentarz\SprzetRepository;
use App\Repository\Inwentarz\TerminSprzetRepository;
use App\Repository\Strazak\StrazakRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\asArray;
use function App\Util\isQueryParam;
use function App\Util\isReqParam;

#[Route(path: 'v1/mod-inwentarz/termin-sprzet')]
class TerminSprzetController extends BaseController {

    use tSprzetRelController;

    public function __construct(
        TerminSprzetRepository $repo,    
        protected StrazakRepository $strazakRepo,    
        protected SprzetRepository $sprzetRepo,
        protected SprzetAttachRepository $attachRepo,
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            'sp.jednostka' => $this->jednostka,
        ];

        if( isQueryParam('strazak_opiekun', $req) ) $criteria['r.strazak_opiekun'] = $req->query->get('strazak_opiekun');
        if( isQueryParam('sprzet', $req) ) $criteria['r.sprzet'] = $req->query->get('sprzet');
        if( isQueryParam('status', $req) ) $criteria['r.status'] = $req->query->get('status');
        if( isQueryParam('rodzaj', $req) ) $criteria['r.rodzaj'] = $req->query->get('rodzaj');
        if( isQueryParam('closeTerm', $req) ) $criteria['#.closeTerm'] = $req->query->get('closeTerm');

        return $criteria;
    }

     protected function onListExtra(Request $req): mixed {
        return [
            // 'strazacy_full' => $this->getStrazacyFull(),
        ];
    }

    
    // protected function getStrazacyFull(): array {
    //     $strazacy = $this->strazakRepo->getStrazacyFull( $this->jednostka?->getId() ?? 0 );
    //     return asArray( $strazacy );
    // }


    protected function onCreate(mixed &$data, Request $req): array {
        /** @var TerminSprzet */ $d = $data; 

         $sprzet_id = (int)$req->request->get('sprzet_id');
        /** @var Sprzet */ $sprzet = $this->sprzetRepo->getSprzet($this->jednostka, $sprzet_id);
        if( !$sprzet ) { return ['Podaj odpowiedni sprzęt!']; }
        $d->setSprzet($sprzet);

        $strazak_opiekun_id = (int)$req->request->get('strazak_opiekun_id');
        /** @var Strazak */ $strazak_opiekun = $this->strazakRepo->getStrazak($this->jednostka, $strazak_opiekun_id);
        if( $strazak_opiekun ) { $d->setStrazakOpiekun($strazak_opiekun); }

        $d->setStatus(0); // domyślnie status 0 - nie wykonano
 
        return [];
    }

    protected function getSprzetImg(mixed &$data)
    {
        /** @var Sprzet */ $sp = $data->getSprzet();   
        $originalUrl = $this->attachRepo->getSprzetMainImgUrl($sp, 0);
        $thumbUrl = $this->attachRepo->getSprzetMainImgUrl($sp, 1);
        $sp->setImgUrl($originalUrl);
        $sp->setImgUrlThumb($thumbUrl);
    }

    protected function onItemExtra(mixed &$data)
    {
        /** @var TerminSprzet */ $sp = $data->getSprzet(); 
        $this->getSprzetImg($data);
    }

    protected function onGet(mixed &$data, Request $req): array
    {
        $this->onItemExtra($data);
        return [];
    }

    protected function onListItem(mixed &$data, Request $req): void
    {
        $this->onItemExtra($data);
    }

    protected function onUpdate(mixed &$data, Request $req): array {
        /** @var StrazakSprzet */ $d = $data; 
        return [];
    }

    /*

    */
    protected function afterCreate(mixed &$data, Request $req): array {
        /** @var StrazakSprzet */ $d = $data; 
        $p = $req->request->all();

        if( $this->isTest($req) ) { return []; }
 
        return [];
    }

}

