<?php

namespace App\Repository\Finanse;

use App\Repository\BaseRepository;
use App\Entity\Finanse\FakturaSprzedawca;
use Doctrine\Persistence\ManagerRegistry;


class FakturaSprzedawcaRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FakturaSprzedawca::class);
    }

}
