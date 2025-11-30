<?php

namespace App\Repository\WydrukKonfig;

use App\Entity\System\Jednostka;
use App\Repository\BaseRepository;
use Doctrine\ORM\QueryBuilder;

abstract class WydrukKonfigSectionsRepo extends BaseRepository
{

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb
        ->join('r.konfig', 'k') 
        ;
    }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
        $qb->orderBy('r.corder', 'ASC');
        return true;
    }

    public function getSections(Jednostka $jednostka, mixed $konfig, string $section): array {
        if( !$konfig ) return [];

        $qb = $this->createQueryBuilder('r')
            ->join('r.konfig', 'k')
            ->where('k.jednostka = :jednostka')
            ->setParameter('jednostka', $jednostka)
            ->andWhere('r.konfig = :konfig')
            ->setParameter('konfig', $konfig)
            ->andWhere('r.section = :section')
            ->setParameter('section', $section)
            ->orderBy('r.corder', 'ASC')
            ->addOrderBy('r.date_edited', 'DESC')
            ;
        return $qb->getQuery()->getResult();
    }
}
