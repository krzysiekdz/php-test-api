<?php

namespace App\Controller\Strazak;

use App\Entity\Strazak\Badanie;
use App\Entity\System\Podmiot;
use App\Repository\Strazak\BadanieRepository;
use App\Repository\Strazak\StrazakAttachRepository;
use App\Repository\Strazak\StrazakRepository;
use App\Repository\System\DictRepository;
use App\Repository\System\PodmiotRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: 'v1/mod-strazak/badania')]
class BadaniaController extends StrazacyDocController {

    public function __construct(
        BadanieRepository $repo,
        DictRepository $dictRepo,
        StrazakAttachRepository $attachRepo,
        StrazakRepository $strazakRepo,
        protected PodmiotRepository $podmiotRepo,
    ) {        
        $this->repo = $repo;
        $this->strazakRepo = $strazakRepo;
        $this->dictRepo = $dictRepo;
        $this->attachRepo = $attachRepo;
    }

    
    protected function belongsToStrazak(mixed $data): bool {
        return $this->strazak->getBadania()->contains( $data );
    }

    protected function onCreateUpdateExtra(mixed &$data, Request $req): array {
        /** @var Badanie */ $d = $data; 

        $lekarz_id = (int)$req->request->get('podmiot_lekarz_id');
        /**@var Podmiot */ $lekarz = $this->podmiotRepo->getPodmiotByType($this->jednostka, $lekarz_id, 1);
        if( $lekarz ) { $d->setPodmiotLekarz($lekarz); }

        return [];
    }

}

