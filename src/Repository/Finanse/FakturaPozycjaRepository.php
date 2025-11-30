<?php

namespace App\Repository\Finanse;

use App\Repository\BaseRepository;
use App\Entity\Finanse\FakturaPozycja;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class FakturaPozycjaRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FakturaPozycja::class);
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb
        ->join('r.faktura', 'f') 
        ;
    }

}
