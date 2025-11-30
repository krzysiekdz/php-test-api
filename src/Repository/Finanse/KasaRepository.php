<?php

namespace App\Repository\Finanse;

use App\Repository\BaseRepository;
use App\Entity\Finanse\Kasa;
use Doctrine\Persistence\ManagerRegistry;


class KasaRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Kasa::class);
    }

}
