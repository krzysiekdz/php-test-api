<?php

namespace App\Controller\Strazak;

use App\Repository\Strazak\UbezpieczenieRepository;
use App\Repository\Strazak\StrazakRepository;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: 'v1/mod-strazak/ubezpieczenia')]
class UbezpieczeniaController extends StrazacyDocController {

    public function __construct(
        UbezpieczenieRepository $repo,
        StrazakRepository $strazakRepo,
    ) {        
        $this->repo = $repo;
        $this->strazakRepo = $strazakRepo;
    }

    
    protected function belongsToStrazak(mixed $data): bool {
        return $this->strazak->getUbezpieczenia()->contains( $data );
    }

}

