<?php

namespace App\Repository\Inwentarz;

use App\Entity\Inwentarz\Sprzet;
use App\Entity\Inwentarz\TerminSprzet;
use App\Entity\System\Jednostka;
use App\Repository\BaseRepository;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class TerminSprzetRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TerminSprzet::class);
    }

    protected int $closeTermDays  = 60;

    protected function listSearch(QueryBuilder &$qb): Orx { 
        return $qb->expr()->orX(
            $qb->expr()->like("sp.nazwa", ':search'),
            $qb->expr()->like("sp.nr_inwent", ':search'),
            $qb->expr()->like("sp.producent", ':search'),
            $qb->expr()->like("sp.nr_seryjny", ':search'),
            $qb->expr()->like("sp.model", ':search'),
            $qb->expr()->like("sp.barcode", ':search'),
            $qb->expr()->like("sp.custom_barcode", ':search'),
            $qb->expr()->like("s.imie", ':search'),
            $qb->expr()->like("s.nazwisko", ':search'),
            $qb->expr()->like("r.nazwa", ':search'),
            $qb->expr()->like("r.opis", ':search'),
        );
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb
        ->leftJoin('r.strazak_opiekun', 's') 
        ->join('r.sprzet', 'sp');

        $this->filterCloseTerm($qb, $criteria);
    }

     protected function filterCloseTerm(QueryBuilder &$qb, array $criteria) {
        if(isset($criteria['#.closeTerm']) && $criteria['#.closeTerm'] > 0) {
            $this->closeTermDays = $criteria['#.closeTerm'];
            $qb
                ->andWhere('r.status = :status')
                ->setParameter('status', 0) // status = aktywne
                ->andWhere('r.data_terminu IS NOT NULL')
                ->andWhere("DATE_SUB(r.data_terminu, {$this->closeTermDays}, 'day') <= CURRENT_DATE()")
            ;
        } 
    }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
        if(isset($criteria['r.status']) && $criteria['r.status'] == 1) {
            $qb->orderBy('r.data_terminu', 'DESC');
        } else {
            $qb->orderBy('r.data_terminu', 'ASC');
        }
        $qb->addOrderBy('r.id', 'ASC');
        return true;
    }

    public function getSprzetRelations(Sprzet $sprzet): array {
        return $this->findBy(['sprzet' => $sprzet]);
    }

    public function countAfterTerm(Jednostka $jednostka): mixed {
        $qb = $this->createQueryBuilder('r');

        $qb
            ->select('count(r.id)')
            ->join('r.sprzet', 'sp') 
            ->where('sp.jednostka = :jednostka')   
            ->setParameter('jednostka', $jednostka)
            ->andWhere('r.status = :status')
            ->setParameter('status', 0) // status = aktywne
            ->andWhere('r.data_terminu IS NOT NULL')
            ->andWhere('r.data_terminu < CURRENT_DATE()')
        ;
        
        return $qb->getQuery()->getSingleScalarResult();
    }

    public function countCloseTerm(Jednostka $jednostka, int $days = 60): mixed {
        $qb = $this->createQueryBuilder('r');

        $qb
            ->select('count(r.id)')
            ->join('r.sprzet', 'sp') 
            ->where('sp.jednostka = :jednostka')   
            ->setParameter('jednostka', $jednostka)
            ->andWhere('r.status = :status')
            ->setParameter('status', 0) // status = aktywne
            ->andWhere('r.data_terminu IS NOT NULL')
            ->andWhere("DATE_SUB(r.data_terminu, {$days}, 'day') <= CURRENT_DATE()")
        ;
        
        return $qb->getQuery()->getSingleScalarResult();
    }

}
