<?php

namespace App\Controller\Strazak;

use App\Repository\Strazak\PrawoJazdyRepository;
use App\Repository\Strazak\StrazakRepository;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: 'v1/mod-strazak/prawo-jazdy')]
class PrawoJazdyController extends StrazacyDocController {

    public function __construct(
        PrawoJazdyRepository $repo,
        StrazakRepository $strazakRepo,
    ) {        
        $this->repo = $repo;
        $this->strazakRepo = $strazakRepo;
    }

    
    protected function belongsToStrazak(mixed $data): bool {
        return $this->strazak->getPrawoJazdy()->contains( $data );
    }

}

