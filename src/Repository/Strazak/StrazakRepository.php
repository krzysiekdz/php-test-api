<?php

namespace App\Repository\Strazak;

use App\Entity\Strazak\Strazak;
use App\Entity\System\Jednostka;
use App\Repository\BaseRepository;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class StrazakRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Strazak::class);
    }

    protected function listSearch(QueryBuilder &$qb): Orx {
        return $qb->expr()->orX(
            $qb->expr()->like("CONCAT(r.imie, ' ', r.nazwisko)", ':search'),
            $qb->expr()->like("CONCAT(r.nazwisko, ' ', r.imie)", ':search'),
            $qb->expr()->like("r.email", ':search'),
            $qb->expr()->like("r.pesel", ':search'),
            $qb->expr()->like("r.nr_tel", ':search'),
            $qb->expr()->like("r.numer_legitymacji", ':search'),
        );
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb
        ->leftJoin('r.user', 'u') 
        ;
    }

    protected function listOrderBy(QueryBuilder &$qb, string $field, string $order): bool {
        $sort = [
            'imie' => 'r.imie',
            'nazwisko' => 'r.nazwisko',
            'data_urodzenia' => 'r.data_urodzenia',

            'wzrost' => 'r.wzrost',
            'numer_buta' => 'r.numer_buta',
            'obwod_w_klatce_piersiowej' => 'r.obwod_w_klatce_piersiowej',
            'obwod_w_pasie' => 'r.obwod_w_pasie',
            'obwod_glowy' => 'r.obwod_glowy',
            'obwod_szyi' => 'r.obwod_szyi',

            'data_wstapienia' => 'r.data_wstapienia',
        ];
        if( !isset( $sort[ $field ] ) ) return false;
        $qb->orderBy( $sort[ $field ] , $order);
        return true;
    }

    protected function listSpecialFilters(QueryBuilder &$qb, string $fname, mixed $fval) {
        if( $fname == 'nouser' ) { $qb->andWhere('r.user IS NULL'); }
    }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
        $qb->orderBy('r.nazwisko','ASC')->addOrderBy('r.imie','ASC');
        return true;
    }

    public function getStrazacy(int $jednostka) {
        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select("r.id as value, CONCAT(r.nazwisko, ' ', r.imie) as text")
            ->from( $this->entityClass, 'r' )
            ->where('r.jednostka = :j')
            ->setParameter('j', $jednostka)
            ->orderBy('r.nazwisko','ASC')
            ->addOrderBy('r.imie','ASC')
            ;
        return $qb->getQuery()->getResult();
    }

    public function getStrazacyFull(int $jednostka) {
        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select("r.id, r.imie, r.drugie_imie, r.nazwisko, r.numer_legitymacji, r.rodzaj, r.in_actions, d.nazwa")
            ->from( $this->entityClass, 'r' )
            ->leftJoin('r.stopien', 'd')
            ->where('r.jednostka = :j')
            ->setParameter('j', $jednostka)
            ->orderBy('r.nazwisko','ASC')
            ->addOrderBy('r.imie','ASC')
            ;
        return $qb->getQuery()->getResult();
    }

    public function getStrazak(Jednostka $jednostka, int $id): ?Strazak {
        return $this->findOneBy([
            'jednostka' => $jednostka, 'id' => $id
        ]);
    }

}
