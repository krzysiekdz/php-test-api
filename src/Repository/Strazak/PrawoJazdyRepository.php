<?php

namespace App\Repository\Strazak;

use App\Entity\Strazak\PrawoJazdy;
use Doctrine\Persistence\ManagerRegistry;


class PrawoJazdyRepository extends StrazakDocRepo
{
    
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PrawoJazdy::class);
    }
}
