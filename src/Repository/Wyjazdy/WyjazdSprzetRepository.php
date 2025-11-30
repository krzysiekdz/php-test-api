<?php

namespace App\Repository\Wyjazdy;

use App\Repository\BaseRepository;

use App\Entity\Wyjazdy\WyjazdSprzet;
use Doctrine\Persistence\ManagerRegistry;


class WyjazdSprzetRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WyjazdSprzet::class);
    }

}
