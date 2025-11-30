<?php

namespace App\Repository\Inwentarz;

use App\Repository\BaseRepository;

use App\Entity\Inwentarz\Magazyn;
use App\Entity\System\Jednostka;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\Persistence\ManagerRegistry;


class MagazynRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Magazyn::class);
    }

    public function getMagazyny(int $jednostka) {
        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select('r.id as value, r.nazwa as text')
            ->from( $this->entityClass, 'r' )
            ->where('r.jednostka = :j')
            ->setParameter('j', $jednostka)
            ->orderBy('r.id','ASC')
            ;
        return $qb->getQuery()->getResult();
    }

    public function getMagazyn(Jednostka $jednostka, int $id): ?Magazyn {
        return $this->findOneBy([
            'jednostka' => $jednostka, 'id' => $id
        ]);
    }

    public function getDefault(Jednostka $jednostka): ?Magazyn {
        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select('r')
            ->from( $this->entityClass, 'r' )
            ->where('r.jednostka = :j')
            ->setParameter('j', $jednostka)
            ->orderBy('r.id','ASC')
            ->setMaxResults(1)
            ;
        $res = $qb->getQuery()->getResult();
        if(!$res) return null;
        else return $res[0];
    }

    protected function listSearch(QueryBuilder &$qb): Orx {
        return $qb->expr()->orX(
            $qb->expr()->like("r.nazwa", ':search')
        );
    }
}
