<?php

namespace App\Repository\Zawody;

use App\Repository\BaseRepository;

use App\Entity\Zawody\Zawody;
use Doctrine\Persistence\ManagerRegistry;


class ZawodyRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Zawody::class);
    }

}
