<?php

namespace App\Repository\WydrukKonfig;

use App\Entity\WydrukKonfig\SzkolenieSkierowanieKonfigSection;
use Doctrine\Persistence\ManagerRegistry;

class SzkolenieSkierowanieKonfigSectionRepository extends WydrukKonfigSectionsRepo
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SzkolenieSkierowanieKonfigSection::class);
    }
  
}
