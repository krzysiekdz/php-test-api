<?php

namespace App\Repository\System;

use App\Entity\System\Dict;
use App\Repository\BaseRepository;

use Doctrine\Persistence\ManagerRegistry;


class DictRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Dict::class);
    }

    public function getWyksztalcenie() {
        return $this->listWhereType(1);
    }

    public function getStopnieStrazackie() {
        return $this->listWhereType(2);
    }

    public function getBadania() {
        return $this->listWhereType(3);
    }

    public function getSzkolenia() {
        return $this->listWhereType(4);
    }

    public function getZarzad() {
        return $this->listWhereType(5);
    }

    public function getKomisja() {
        return $this->listWhereType(6);
    }

    public function getPrawoJazdy() {
        return $this->listWhereType(7);
    }

    public function getPaliwa() {
        return $this->listWhereType(8);
    }

    public function getSprzetKat() {
        return $this->listWhereType(9);
    }

    public function getJM() {
        return $this->listWhereType(10);
    }

    public function getWyjazdy() {
        return $this->listWhereType(11);
    }

    public function getWyjazdyGospodarcze() {
        return $this->listWhereType(16);
    }

    public function getZawody() {
        return $this->listWhereType(12);
    }

    public function getDokumenty() {
        return $this->listWhereType(13);
    }

    public function getSkladki() {
        return $this->listWhereType(14);
    }

    public function getFormyPlatnosci() {
        return $this->listWhereType(15);
    }

    protected function listWhereType(int $type) {
        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select('r.nazwa, r.ident')
            ->from( $this->entityClass, 'r' )
            ->where('r.type = :type')
            ->setParameter('type', $type)
            ->orderBy('r.corder','ASC')
            ;
        return $qb->getQuery()->getResult();
    }

}
