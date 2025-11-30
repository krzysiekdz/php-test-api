<?php

namespace App\Repository\Finanse;

use App\Repository\BaseRepository;
use App\Entity\Finanse\Skladka;
use Doctrine\Persistence\ManagerRegistry;

use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Query\Expr\Orx;


class SkladkaRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Skladka::class);
    }

    protected function listSearch(QueryBuilder &$qb): Orx {
        return $qb->expr()->orX(
            $qb->expr()->like("CONCAT(s.imie, ' ', s.nazwisko)", ':search'),
            $qb->expr()->like("CONCAT(s.nazwisko, ' ', s.imie)", ':search'),
            $qb->expr()->like("i.nazwa", ':search'),
        );
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb->join('r.strazak', 's'); 
        $qb->leftJoin('r.odbiorca', 'o'); 
        $qb->join('r.skladka_info', 'i'); 
    }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
        $qb->orderBy('r.data_wplaty', 'DESC');
        return true;
    }


}
