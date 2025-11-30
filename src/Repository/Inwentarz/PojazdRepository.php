<?php

namespace App\Repository\Inwentarz;

use App\Repository\BaseRepository;

use App\Entity\Inwentarz\Pojazd;
use App\Entity\System\Jednostka;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class PojazdRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Pojazd::class);
    }

    public function getPojazdy(int $jednostka) {
        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select("r.id as value, CONCAT(r.producent, ' ', r.nr_rej) as text")
            ->from( $this->entityClass, 'r' )
            ->where('r.jednostka = :j')
            ->setParameter('j', $jednostka)
            ->orderBy('r.id','ASC')
            ;
        return $qb->getQuery()->getResult();
    }

    public function getPojazd(Jednostka $jednostka, int $id): ?Pojazd {
        return $this->findOneBy([
            'jednostka' => $jednostka, 'id' => $id
        ]);
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        if( !empty( $criteria['#.has_equip'] ) ) {
            $qb->andWhere('r.sprzet_rel is not null');
        }
    }

}
