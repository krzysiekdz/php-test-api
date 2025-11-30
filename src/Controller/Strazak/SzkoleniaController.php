<?php

namespace App\Controller\Strazak;

use App\Entity\Strazak\Szkolenie;
use App\Entity\System\Podmiot;
use App\Repository\Strazak\StrazakAttachRepository;
use App\Repository\Strazak\SzkolenieRepository;
use App\Repository\Strazak\StrazakRepository;
use App\Repository\System\DictRepository;
use App\Repository\System\PodmiotRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: 'v1/mod-strazak/szkolenia')]
class SzkoleniaController extends StrazacyDocController {

    public function __construct(
        SzkolenieRepository $repo,
        StrazakRepository $strazakRepo,
        StrazakAttachRepository $attachRepo,
        DictRepository $dictRepo,
        protected PodmiotRepository $podmiotRepo,
    ) {        
        $this->repo = $repo;
        $this->strazakRepo = $strazakRepo;
        $this->attachRepo = $attachRepo;    
        $this->dictRepo = $dictRepo;
    }

    
    protected function belongsToStrazak(mixed $data): bool {
        return $this->strazak->getSzkolenia()->contains( $data );
    }

    protected function onCreateUpdateExtra(mixed &$data, Request $req): array {
        /** @var Szkolenie */ $d = $data; 

        $org_id = (int)$req->request->get('podmiot_organizator_id');
        /**@var Podmiot */ $org = $this->podmiotRepo->getPodmiotByType($this->jednostka, $org_id, 2);
        if( $org ) { $d->setPodmiotOrganizator($org); }
        
        return [];
    }

}

