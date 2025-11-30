<?php

namespace App\Repository;

use App\Entity\System\Jednostka;
use App\Repository\BaseRepository;

use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Query\Expr\Orx;

abstract class AttachmentRepo extends BaseRepository
{
    
    protected function listSearch(QueryBuilder &$qb): Orx {
        return $qb->expr()->orX(
            $qb->expr()->like("r.name", ':search'),
            $qb->expr()->like("r.ext", ':search'),
        );
    }

    protected function listOrderBy(QueryBuilder &$qb, string $field, string $order): bool
    {
        $sort = [
            'name' => 'r.name',
        ];
        if( !isset( $sort[ $field ] ) ) return false;
        $qb->orderBy( $sort[ $field ] , $order);
        return true;
    }

    public function getOneByHash(Jednostka $jednostka, string $hash): mixed {
        $qb = $this->getEntityManager()->createQueryBuilder();

        $qb->select('r')
            ->from( $this->entityClass, 'r' )
            ->where('r.hash = :hash')
            ->setParameter('hash', $hash)
            ->andWhere('r.status = 2')
            ->setMaxResults(1)
        ;
        return $qb->getQuery()->getOneOrNullResult();
    }

}
