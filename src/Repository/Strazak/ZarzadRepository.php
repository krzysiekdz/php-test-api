<?php

namespace App\Repository\Strazak;

use App\Repository\BaseRepository;

use App\Entity\Strazak\Zarzad;
use Doctrine\Persistence\ManagerRegistry;


class ZarzadRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Zarzad::class);
    }

}
