<?php

namespace App\Repository\WydrukKonfig;

use App\Entity\WydrukKonfig\SzkolenieSkierowanieKonfig;
use Doctrine\Persistence\ManagerRegistry;

class SzkolenieSkierowanieKonfigRepository extends WydrukKonfigRepo
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SzkolenieSkierowanieKonfig::class);
    }
}
