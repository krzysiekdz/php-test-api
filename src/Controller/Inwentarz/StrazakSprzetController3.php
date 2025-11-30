<?php

namespace App\Controller\Inwentarz;

use App\Controller\BaseController;
use App\Entity\Inwentarz\InwentarzHistoria;
use App\Entity\Inwentarz\MagazynSprzet;
use App\Entity\Inwentarz\Params\SprzetKategorie;
use App\Entity\Inwentarz\Sprzet;
use App\Entity\Inwentarz\StrazakSprzet;
use App\Entity\Strazak\Strazak;
use App\Repository\Inwentarz\InwentarzHistoriaRepository;
use App\Repository\Inwentarz\MagazynRepository;
use App\Repository\Inwentarz\MagazynSprzetRepository;
use App\Repository\Inwentarz\SprzetAttachRepository;
use App\Repository\Inwentarz\SprzetRepository;
use App\Repository\Inwentarz\StrazakSprzetRepository;
use App\Repository\Strazak\StrazakRepository;
use App\Service\SprzetLokalizacjeService;
use App\Service\SprzetParams\SprzetParamsService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

use function App\Util\asArray;
use function App\Util\isQueryParam;
use function App\Util\isReqParam;

#[Route(path: 'v3/mod-inwentarz/strazak-sprzet')]
class StrazakSprzetController3 extends BaseController {

    use tSprzetRelController;

    public function __construct(
        StrazakSprzetRepository $repo,    
        protected StrazakRepository $strazakRepo,    
        protected SprzetRepository $sprzetRepo,
        protected SprzetAttachRepository $attachRepo,
        protected SprzetParamsService $sprzetParamsService,
        protected SprzetLokalizacjeService $sprzetLokalizacjeService,
    ) {        
        $this->repo = $repo;
    }

    protected function passListCriteria(Request $req): array {
        $criteria = [
            's.jednostka' => $this->jednostka,
            '#.v3' => 1,
        ];

        if( isQueryParam('strazak', $req) ) $criteria['r.strazak'] = $req->query->get('strazak');
        if( isQueryParam('sprzet', $req) ) $criteria['r.sprzet'] = $req->query->get('sprzet');

        if( isQueryParam('id_lokalizacja', $req) ) $criteria['#.id_lokalizacja'] = $req->query->get('id_lokalizacja');
        if( isQueryParam('typ_srodka', $req) ) $criteria['sp.typ_srodka'] = $req->query->get('typ_srodka');
        if( isQueryParam('kat1', $req) ) $criteria['#.kat1'] = $req->query->get('kat1');
        if( isQueryParam('kat2', $req) ) $criteria['#.kat2'] = $req->query->get('kat2');
        if( isQueryParam('kat3', $req) ) $criteria['#.kat3'] = $req->query->get('kat3');
        if( isQueryParam('kat4', $req) ) $criteria['#.kat4'] = $req->query->get('kat4');
        if( isQueryParam('kat5', $req) ) $criteria['#.kat5'] = $req->query->get('kat5');
        if( isQueryParam('kat6', $req) ) $criteria['#.kat6'] = $req->query->get('kat6');

        return $criteria;
    }

     protected function onListExtra(Request $req): mixed {
        return [
            // 'strazacy' => $this->getStrazacy(),
            'strazacy_full' => $this->getStrazacyFull(),
            'lokalizacje' => (object)$this->sprzetLokalizacjeService->getLokalizacje( $this->jednostka ),
        ];
    }

    protected function getStrazacy(): array {
        $strazacy = $this->strazakRepo->getStrazacy( $this->jednostka?->getId() ?? 0 );
        return asArray( $strazacy );
    }

    protected function getStrazacyFull(): array {
        $strazacy = $this->strazakRepo->getStrazacyFull( $this->jednostka?->getId() ?? 0 );
        return asArray( $strazacy );
    }


    protected function onCreate(mixed &$data, Request $req): array {
        /** @var StrazakSprzet */ $d = $data; 

        $strazak_id = (int)$req->request->get('strazak_id');
        /** @var Strazak */ $strazak = $this->strazakRepo->getStrazak($this->jednostka, $strazak_id);
        if( !$strazak ) { return ['Podaj odpowiedniego strażaka!']; }
        $d->setStrazak($strazak);

        $sprzet_id = (int)$req->request->get('sprzet_id');
        /** @var Sprzet */ $sprzet = $this->sprzetRepo->getSprzet($this->jednostka, $sprzet_id);
        if( !$sprzet ) { return ['Podaj odpowiedni sprzęt!']; }
        $d->setSprzet($sprzet);

        $d->setIlosc(1); //legacy 
        $d->setIloscWydana(1);
        $d->setIloscZwrot(0);

        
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
        /** @var SprzetStrazak */ $sp = $data->getSprzet(); 
       
        // $this->fillSprzetRel($data);
        $data->params = $this->sprzetParamsService->decorateWithParams( $data ) ?? [];
        $data->kategorie = $sp->kategorie?->map(fn(SprzetKategorie $k) => $k->asArray())->toArray() ?? [];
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

