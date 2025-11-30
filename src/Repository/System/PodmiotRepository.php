<?php

namespace App\Repository\System;

use App\Repository\BaseRepository;

use App\Entity\System\Podmiot;
use App\Entity\System\Jednostka;
use Doctrine\Persistence\ManagerRegistry;


class PodmiotRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Podmiot::class);
    }

    // public function getPodmioty(int $jednostka, int $type) {
    //     $qb = $this->getEntityManager()->createQueryBuilder();
    //     $qb->select("r.id as value, CONCAT(r.producent, ' ', r.nr_rej) as text")
    //         ->from( $this->entityClass, 'r' )
    //         ->where('r.jednostka = :j')
    //         ->setParameter('j', $jednostka)
    //         ->orderBy('r.id','ASC')
    //         ;
    //     return $qb->getQuery()->getResult();
    // }

    public function getPodmiot(Jednostka $jednostka, int $id): ?Podmiot {
        return $this->findOneBy([
            'jednostka' => $jednostka, 'id' => $id
        ]);
    }

    public function getPodmiotByType(Jednostka $jednostka, int $id, int $type): ?Podmiot {
        return $this->findOneBy([
            'jednostka' => $jednostka, 'id' => $id, 'type' => $type
        ]);
    }

}
