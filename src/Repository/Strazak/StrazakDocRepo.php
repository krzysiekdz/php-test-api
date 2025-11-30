<?php

namespace App\Repository\Strazak;

use App\Entity\System\Jednostka;
use App\Repository\BaseRepository;

use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Query\Expr\Orx;


abstract class StrazakDocRepo extends BaseRepository
{
    
    protected function listSearch(QueryBuilder &$qb): Orx {
        return $qb->expr()->orX(
            $qb->expr()->like("CONCAT(s.imie, ' ', s.nazwisko)", ':search'),
            $qb->expr()->like("CONCAT(s.nazwisko, ' ', s.imie)", ':search'),
            $qb->expr()->like("r.nazwa", ':search'),
            $qb->expr()->like("r.numer", ':search'),
        );
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb->join('r.strazak', 's'); 
        $this->filterCloseTerm($qb, $criteria);
        $this->filterStatus($qb, $criteria);

        if(isset($criteria['#.czy_archiwalny']) && $criteria['#.czy_archiwalny'] == 0 ) {
            $qb->andWhere('r.czy_archiwalny  IS NULL OR r.czy_archiwalny = 0');
        }
        else if(isset($criteria['#.czy_archiwalny'])) {
            $qb->andWhere('r.czy_archiwalny = 1');
        }
    }

    protected function filterCloseTerm(QueryBuilder &$qb, array $criteria) {
        if(isset($criteria['#.closeTerm']) && $criteria['#.closeTerm'] > 0) {
            $closeTermDays = $criteria['#.closeTerm'];
            $qb
                ->andWhere('r.czy_archiwalny  IS NULL OR r.czy_archiwalny = 0')
                ->andWhere("r.date_start < CURRENT_DATE() AND r.date_start IS NOT NULL")
                ->andWhere('r.data_waznosci IS NOT NULL')
                ->andWhere("DATE_SUB(r.data_waznosci, {$closeTermDays}, 'day') <= CURRENT_DATE()")
                // ->orderBy('r.data_waznosci', 'ASC')
                // ->andWhere('r.status = 1') // wykonane
            ;
        } 
    }

    //status 0 = aktywne -> czy_archiwalny = 0 or is Null, date_start < CURRENT_DATE() AND data_waznosci IS NOT NULL
    //status 1 = archiwalne -> czy_archiwalny = 1
    //status 2 = do wykonania -> czy_archiwalny = 0 or is null, date_start => CURRENT_DATE() 
    //status 3 = po terminie  -> czy_archiwalny = 0 or is Null, date_start < CURRENT_DATE() and data_waznosci < CURRENT_DATE()
    //status 4 = bezterminowe -> czy_archiwalny = 0 or is Null, date_start < CURRENT_DATE() and data_waznosci IS NULL
    protected function filterStatus(QueryBuilder &$qb, array $criteria) {
        if(isset($criteria['#._status'])) {
            $status = $criteria['#._status'];

            if($status == 0) {
                 $qb
                ->andWhere('r.czy_archiwalny  IS NULL OR r.czy_archiwalny = 0')
                ->andWhere("r.date_start < CURRENT_DATE() AND r.date_start IS NOT NULL")
                ->andWhere('r.data_waznosci IS NOT NULL')
                // ->orderBy('r.data_waznosci', 'ASC')
                // ->andWhere('r.status = 0') // teraz nie bierzemy pod uwagę pola status, tylko date_start
                ;
            }
            else if($status == 1) {
                 $qb
                ->andWhere('r.czy_archiwalny = 1')
                // ->orderBy('r.date_start', 'DESC')
                ;
            }
            else if($status == 2) {
                  $qb
                ->andWhere('r.czy_archiwalny  IS NULL OR r.czy_archiwalny = 0')
                ->andWhere("r.date_start >= CURRENT_DATE() OR r.date_start IS NULL")
                // ->orderBy('r.date_start', 'ASC')
                ;
            }
            else if($status == 3) {
                $qb
                ->andWhere('r.czy_archiwalny  IS NULL OR r.czy_archiwalny = 0')
                ->andWhere("r.date_start < CURRENT_DATE() AND r.date_start IS NOT NULL")
                ->andWhere('r.data_waznosci IS NOT NULL AND r.data_waznosci < CURRENT_DATE()')
                // ->orderBy('r.data_waznosci', 'ASC')
                ;
            }
            else if($status == 4) {
                 $qb
                ->andWhere('r.czy_archiwalny  IS NULL OR r.czy_archiwalny = 0')
                ->andWhere("r.date_start < CURRENT_DATE() AND r.date_start IS NOT NULL")
                ->andWhere('r.data_waznosci IS NULL')
                // ->orderBy('r.date_start', 'DESC')
                ;
            }
        } 
    }

    protected function modifyGetOneQuery(QueryBuilder &$qb, array $criteria) {
        $qb
            ->join('r.strazak', 's')
            ->andWhere('s.jednostka = :jednostka' )
            ->setParameter('jednostka', $criteria['jednostka'])
        ;
    }

    protected function listOrderBy(QueryBuilder &$qb, string $field, string $order): bool
    {
        $sort = [
            'nazwa' => 'r.nazwa',
            'date_start' => 'r.date_start',
            'date_end' => 'r.date_end',
            'data_waznosci' => 'r.data_waznosci',
        ];
        if( !isset( $sort[ $field ] ) ) return false;
        $qb->orderBy( $sort[ $field ] , $order);
        return true;
    }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
         if(isset($criteria['#._status'])) {
            $status = $criteria['#._status'];

            if($status == 0) {
                 $qb->orderBy('r.data_waznosci', 'ASC');
            }
            else if($status == 1) {
                 $qb->orderBy('r.date_start', 'DESC');
            }
            else if($status == 2) {
                  $qb->orderBy('r.date_start', 'ASC');
            }
            else if($status == 3) {
                $qb->orderBy('r.data_waznosci', 'ASC');
            }
            else if($status == 4) {
                 $qb->orderBy('r.date_start', 'DESC');
            }
            else if($status == 99) {
                 $qb->orderBy('r.date_start', 'DESC');
            }
            return true;
        } 
        else if(isset($criteria['#.closeTerm'])) {
            $qb->orderBy('r.data_waznosci', 'ASC');
            return true;
        }
        return false;
    }

     public function countAfterTerm(Jednostka $jednostka, int $status): mixed {
        $qb = $this->createQueryBuilder('r');

        $qb
            ->select('count(r.id)')
            ->join('r.strazak', 's') 
            ->where('s.jednostka = :jednostka')   
            ->setParameter('jednostka', $jednostka)
            // ->andWhere('r.status = :status')
            // ->setParameter('status', $status)
            ->andWhere('r.czy_archiwalny  IS NULL OR r.czy_archiwalny = 0')
            ->andWhere("r.date_start < CURRENT_DATE() AND r.date_start IS NOT NULL")
            ->andWhere('r.data_waznosci IS NOT NULL AND r.data_waznosci < CURRENT_DATE()')
        ;

        // if($status == 1 ) { //wykonane
        //     $qb
        //     ->andWhere('r.data_waznosci IS NOT NULL')
        //     ->andWhere('r.data_waznosci < CURRENT_DATE()')
        //     ; 
        // }
        // else if ( $status == 0 ) { //skierowanie
        //     $qb
        //     ->andWhere('r.date_start IS NOT NULL')
        //     ->andWhere('r.date_start < CURRENT_DATE()')
        //     ; 
        // }
        
        return $qb->getQuery()->getSingleScalarResult();
    }

    public function countCloseTerm(Jednostka $jednostka, int $status, int $days = 60): mixed {
        $qb = $this->createQueryBuilder('r');

        $qb
            ->select('count(r.id)')
            ->join('r.strazak', 's') 
            ->where('s.jednostka = :jednostka')   
            ->setParameter('jednostka', $jednostka)
            // ->andWhere('r.status = :status')
            // ->setParameter('status', $status)
            ->andWhere('r.czy_archiwalny  IS NULL OR r.czy_archiwalny = 0')
            ->andWhere("r.date_start < CURRENT_DATE() AND r.date_start IS NOT NULL")
            ->andWhere('r.data_waznosci IS NOT NULL')
            ->andWhere("DATE_SUB(r.data_waznosci, {$days}, 'day') <= CURRENT_DATE()")
        ;

        // if($status == 1 ) { //wykonane
        //     $qb
        //     ->andWhere('r.data_waznosci IS NOT NULL')
        //     ->andWhere("DATE_SUB(r.data_waznosci, {$days}, 'day') <= CURRENT_DATE()")
        //     ; 
        // }
        // else if ( $status == 0 ) { //skierowanie
        //     $qb
        //     ->andWhere('r.date_start IS NOT NULL')
        //     ; 
        // }
        
        return $qb->getQuery()->getSingleScalarResult();
    }

}
