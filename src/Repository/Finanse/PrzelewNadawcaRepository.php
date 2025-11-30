<?php

namespace App\Repository\Finanse;

use App\Repository\BaseRepository;
use App\Entity\Finanse\PrzelewNadawca;
use Doctrine\Persistence\ManagerRegistry;


class PrzelewNadawcaRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PrzelewNadawca::class);
    }

}
