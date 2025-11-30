<?php

namespace App\Repository\System;

use App\Repository\BaseRepository;

use App\Entity\System\Grupa;
use Doctrine\Persistence\ManagerRegistry;


class GrupaRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Grupa::class);
    }

}
