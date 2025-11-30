<?php

namespace App\Repository\Inwentarz;

use App\Entity\Inwentarz\LokalizacjaSprzetu;
use App\Repository\BaseRepository;

use App\Entity\System\Jednostka;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\Persistence\ManagerRegistry;


class LokalizacjaSprzetuRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LokalizacjaSprzetu::class);
    }

    public function getLokalizacje($jednostka) {
        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select('r')
            ->from( $this->entityClass, 'r' )
            ->where('r.jednostka = :j')
            ->setParameter('j', $jednostka)
            ->orderBy('r.nazwa','ASC')
            ;
        return $qb->getQuery()->getResult();
    }

    public function getLokalizacja(Jednostka $jednostka, int $id): ?LokalizacjaSprzetu {
        return $this->findOneBy([
            'jednostka' => $jednostka, 'id' => $id
        ]);
    }

    protected function listSearch(QueryBuilder &$qb): Orx {
        return $qb->expr()->orX(
            $qb->expr()->like("r.nazwa", ':search')
        );
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        if( isset( $criteria['#.idparent'] ) ) {
            $idparent = (int)$criteria['#.idparent'];
            if($idparent == 0) {
                $qb->andWhere($qb->expr()->isNull('r.idparent'));
            } else if($idparent > 0) {
                $qb->andWhere('r.idparent = :idparent')
                    ->setParameter('idparent', $idparent);
            }
        }
    }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
        $qb->orderBy('r.nazwa', 'ASC'); 
        // $qb->addOrderBy('r.id', 'DESC');
        return true;
    }
}
