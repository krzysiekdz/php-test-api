<?php

namespace App\Repository\Wyjazdy;

use App\Entity\Strazak\Strazak;
use App\Entity\System\Jednostka;
use App\Entity\Wyjazdy\Wyjazd;
use App\Repository\BaseRepository;

use App\Entity\Wyjazdy\WyjazdStrazak;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class WyjazdStrazakRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WyjazdStrazak::class);
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria)
    {
        $qb
            ->join('r.strazak', 's')
            ->join('r.wyjazd', 'w');
    }

    protected function listSearch(QueryBuilder &$qb): Orx
    {
        return $qb->expr()->orX(
            $qb->expr()->like("CONCAT(s.imie, ' ', s.nazwisko)", ':search'),
            $qb->expr()->like("CONCAT(s.nazwisko, ' ', s.imie)", ':search'),
        );
    }

    public function getOneBy(Wyjazd $wyjazd, Strazak $strazak): ?WyjazdStrazak
    {
        return $this->findOneBy([
            'wyjazd' => $wyjazd, 'strazak' => $strazak,
        ]);
    }

    public function getByWyjazd(Wyjazd $wyjazd): array
    {
        return $this->findBy(['wyjazd' => $wyjazd]);
    }
}
