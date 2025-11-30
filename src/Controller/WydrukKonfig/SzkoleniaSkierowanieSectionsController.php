<?php

namespace App\Controller\WydrukKonfig;

use App\Repository\WydrukKonfig\SzkolenieSkierowanieKonfigRepository;
use App\Repository\WydrukKonfig\SzkolenieSkierowanieKonfigSectionRepository;
use Symfony\Component\Routing\Annotation\Route;


#[Route(path: 'v1/mod-wydruk-konfig/szkolenia-skierowanie-sections')]
class SzkoleniaSkierowanieSectionsController extends WydrukKonfigSectionsController {

    public function __construct(
        SzkolenieSkierowanieKonfigSectionRepository $repo,    
        SzkolenieSkierowanieKonfigRepository $wydrukKonfigRepo,    
    ) {        
        $this->repo = $repo;
        $this->wydrukKonfigRepo = $wydrukKonfigRepo;
    }

}

