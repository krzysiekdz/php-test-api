<?php

namespace App\Repository\Zawody;

use App\Repository\BaseRepository;
use App\Entity\Zawody\ZawodyStrazak;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class ZawodyStrazakRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ZawodyStrazak::class);
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb
            ->join('r.zawody', 'z')
            ->join('r.strazak', 's')
        ;
    }

}