<?php

namespace App\Repository\Wyjazdy;

use App\Entity\System\Jednostka;
use App\Repository\BaseRepository;

use App\Entity\Wyjazdy\Wyjazd;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class WyjazdRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Wyjazd::class);
    }

    public function getWyjazd(Jednostka $jednostka, int $id): ?Wyjazd {
        return $this->findOneBy([
            'jednostka' => $jednostka, 'id' => $id
        ]);
    }

    protected function listSearch(QueryBuilder &$qb): Orx {
        return $qb->expr()->orX(
            $qb->expr()->like("r.nr_wyjazdu", ':search')
        );
    }

}
