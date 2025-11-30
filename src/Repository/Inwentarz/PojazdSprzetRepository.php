<?php

namespace App\Repository\Inwentarz;

use App\Entity\Inwentarz\PojazdLokalizacja;
use App\Repository\BaseRepository;

use App\Entity\Inwentarz\PojazdSprzet;
use App\Entity\Inwentarz\Sprzet;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class PojazdSprzetRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PojazdSprzet::class);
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
            $qb->expr()->like("p.nr_rej", ':search'),
            $qb->expr()->like("p.producent", ':search'),
            $qb->expr()->like("plok.nazwa", ':search'),            
            $qb->expr()->like("r.uwagi", ':search'),            
        );
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb
        ->join('r.pojazd', 'p') 
        ->leftJoin('r.pojazd_lok', 'plok') //join robi, że nie dolaczamy wierszy, ktore maja pojazd_lok = null, wiec nalezy leftJoin 
        ->join('r.sprzet', 'sp') 
        ->leftJoin('r.magazyn', 'm') 
        ->andWhere($qb->expr()->gt('r.ilosc', 0))
        // ->andWhere("p.jednostka = :j")
        // ->setParameter('j', $criteria['#.jednostka'])
        ;

        if( !empty($criteria['#.pojazd']) && $criteria['#.pojazd'] > 0) {
            $qb
            ->andWhere('r.pojazd = :pojazd')
            ->setParameter('pojazd', $criteria['#.pojazd']);
        }
    }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
        // $qb->orderBy('p.id', 'ASC');
        $qb->orderBy('r.data_op', 'DESC');
        $qb->addOrderBy('r.id', 'DESC');
        return true;
    }

    public function getRelations(Sprzet $sprzet): array {
        return $this->findBy(['sprzet' => $sprzet]);
    }

    public function getLokalizacjaRelations(PojazdLokalizacja $item): array {
        return $this->findBy(['pojazd_lok' => $item]);
    }

}
