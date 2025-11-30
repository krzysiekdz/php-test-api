<?php

namespace App\Repository\System;

use App\Repository\BaseRepository;

use App\Entity\System\Jednostka;
use Doctrine\Persistence\ManagerRegistry;


class JednostkaRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Jednostka::class);
    }

}
