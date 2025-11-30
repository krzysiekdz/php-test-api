<?php

namespace App\Repository\Strazak;


use App\Entity\Strazak\Szkolenie;
use Doctrine\Persistence\ManagerRegistry;


class SzkolenieRepository extends StrazakDocRepo
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Szkolenie::class);
    }

}
