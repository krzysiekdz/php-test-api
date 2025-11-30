<?php

namespace App\Repository\Finanse;

use App\Repository\BaseRepository;
use App\Entity\Finanse\Kontrahent;
use Doctrine\Persistence\ManagerRegistry;


class KontrahentRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Kontrahent::class);
    }

}
