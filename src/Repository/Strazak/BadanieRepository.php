<?php

namespace App\Repository\Strazak;

use App\Entity\Strazak\Badanie;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class BadanieRepository extends StrazakDocRepo
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Badanie::class);
    }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
        $qb->orderBy('r.data_waznosci', 'ASC');
        return true;
    }
}
