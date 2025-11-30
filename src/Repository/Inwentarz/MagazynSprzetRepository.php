<?php

namespace App\Repository\Inwentarz;

use App\Entity\Inwentarz\Magazyn;
use App\Repository\BaseRepository;

use App\Entity\Inwentarz\MagazynSprzet;
use App\Entity\Inwentarz\Sprzet;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class MagazynSprzetRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MagazynSprzet::class);
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb
        ->join('r.magazyn', 'm') 
        ->join('r.sprzet', 'sp') 
        ->andWhere($qb->expr()->gt('r.ilosc', 0))
        // ->andWhere("m.jednostka = :j")
        // ->setParameter('j', $criteria['#.jednostka']) //osiagniete poprzez criteria['m.jednostka']
        ;
        
        
        if( !empty($criteria['#.magazyn']) && $criteria['#.magazyn'] > 0) {
            $qb
            ->andWhere('r.magazyn = :magazyn')
            ->setParameter('magazyn', $criteria['#.magazyn']);
        }
    }

    protected function listSearch(QueryBuilder &$qb): Orx { 
        return $qb->expr()->orX(
            $qb->expr()->like("sp.nazwa", ':search'),
            $qb->expr()->like("sp.nr_inwent", ':search'),
            $qb->expr()->like("sp.producent", ':search'),
            $qb->expr()->like("sp.model", ':search'),
            $qb->expr()->like("sp.nr_seryjny", ':search'),
            $qb->expr()->like("sp.opis_dodatkowy", ':search'),
            $qb->expr()->like("sp.barcode", ':search'),
            $qb->expr()->like("sp.custom_barcode", ':search'),
            $qb->expr()->like("m.nazwa", ':search'),
            $qb->expr()->like("r.uwagi", ':search'),
        );
    }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
        // $qb->orderBy('m.id', 'ASC');
        $qb->orderBy('r.data_op', 'DESC');
        $qb->addOrderBy('r.id', 'DESC');
        return true;
    }

    public function getOneBy(Magazyn $magazyn, Sprzet $sprzet): ?MagazynSprzet {
        return $this->findOneBy([
            'magazyn' => $magazyn, 'sprzet' => $sprzet,
        ]);
    }

    public function getRelations(Sprzet $sprzet): array {
        return $this->findBy(['sprzet' => $sprzet]);
    }

    public function getStockRelations(Magazyn $m): array {
        return $this->findBy(['magazyn' => $m]);
    }

}
