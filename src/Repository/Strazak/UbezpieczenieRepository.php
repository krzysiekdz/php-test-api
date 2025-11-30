<?php

namespace App\Repository\Strazak;

use App\Entity\Strazak\Ubezpieczenie;
use Doctrine\Persistence\ManagerRegistry;


class UbezpieczenieRepository extends StrazakDocRepo
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ubezpieczenie::class);
    }

}
