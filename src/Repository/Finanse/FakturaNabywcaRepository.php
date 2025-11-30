<?php

namespace App\Repository\Finanse;

use App\Repository\BaseRepository;
use App\Entity\Finanse\FakturaNabywca;
use Doctrine\Persistence\ManagerRegistry;


class FakturaNabywcaRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FakturaNabywca::class);
    }

}
