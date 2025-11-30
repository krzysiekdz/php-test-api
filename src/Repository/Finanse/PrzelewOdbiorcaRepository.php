<?php

namespace App\Repository\Finanse;

use App\Repository\BaseRepository;
use App\Entity\Finanse\PrzelewOdbiorca;
use Doctrine\Persistence\ManagerRegistry;


class PrzelewOdbiorcaRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PrzelewOdbiorca::class);
    }

}
