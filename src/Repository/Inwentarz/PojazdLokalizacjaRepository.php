<?php

namespace App\Repository\Inwentarz;

use App\Repository\BaseRepository;
use App\Entity\Inwentarz\PojazdLokalizacja;
use App\Entity\System\Jednostka;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\Persistence\ManagerRegistry;


class PojazdLokalizacjaRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PojazdLokalizacja::class);
    }

    public function getLokalizacje(int $jednostka) {
        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select("r.id as value, r.nazwa as text")
            ->from( $this->entityClass, 'r' )
            ->where('r.jednostka = :j')
            ->setParameter('j', $jednostka)
            ->orderBy('r.nazwa','ASC')
            ;
        return $qb->getQuery()->getResult();
    }

    public function getSkrytka(Jednostka $jednostka, int $id): ?PojazdLokalizacja {
        return $this->findOneBy([
            'jednostka' => $jednostka, 'id' => $id
        ]);
    }

    protected function listSearch(QueryBuilder &$qb): Orx {
        return $qb->expr()->orX(
            $qb->expr()->like("r.nazwa", ':search')
        );
    }

}
