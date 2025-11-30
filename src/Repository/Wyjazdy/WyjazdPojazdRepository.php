<?php

namespace App\Repository\Wyjazdy;

use App\Repository\BaseRepository;

use App\Entity\Wyjazdy\WyjazdPojazd;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class WyjazdPojazdRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WyjazdPojazd::class);
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb
            ->join('r.pojazd', 'p')
            ->join('r.wyjazd', 'w')
        ;
    }

}
