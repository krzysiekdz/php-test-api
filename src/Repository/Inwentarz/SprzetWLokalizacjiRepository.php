<?php

namespace App\Repository\Inwentarz;

use App\Entity\Inwentarz\Sprzet;
use App\Entity\Inwentarz\SprzetWLokalizacji;
use App\Repository\BaseRepository;

use App\Entity\System\Jednostka;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\Persistence\ManagerRegistry;


class SprzetWLokalizacjiRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SprzetWLokalizacji::class);
    }

    // public function getLokalizacje(int $jednostka) {
    //     $qb = $this->getEntityManager()->createQueryBuilder();
    //     $qb->select('r')
    //         ->from( $this->entityClass, 'r' )
    //         ->where('r.jednostka = :j')
    //         ->setParameter('j', $jednostka)
    //         ->orderBy('r.id','ASC')
    //         ;
    //     return $qb->getQuery()->getResult();
    // }

    public function getItem(Sprzet $sprzet, int $id): ?SprzetWLokalizacji {
        return $this->findOneBy([
            'sprzet'=> $sprzet, 'id' => $id
        ]);
    }

    // protected function listSearch(QueryBuilder &$qb): Orx {
    //     return $qb->expr()->orX(
    //         $qb->expr()->like("r.nazwa", ':search')
    //     );
    // }
}
