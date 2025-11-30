<?php

namespace App\Repository\Dashboard;


use App\Entity\Strazak\Szkolenie;
use App\Entity\System\Jednostka;
use App\Repository\Strazak\StrazakDocRepo;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;


class SzkolenieDashbRepo extends StrazakDocRepo
{

    protected bool $preventOrderBy = true;

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Szkolenie::class);
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb->join('r.strazak', 's');

        if(!isset($criteria['status'])) return;

        if($criteria['status'] == 1 ) { //wykonane
            $qb
                ->andWhere('r.czy_archiwalny  IS NULL OR r.czy_archiwalny = 0')
                ->andWhere('r.data_waznosci IS NOT NULL')
                ->andWhere("DATE_SUB(r.data_waznosci, 60, 'day') <= CURRENT_DATE()")
                ->orderBy('r.data_waznosci', 'ASC')
            ; 
        }
        else if ( $criteria['status'] == 0 ) { //skierowanie
            $qb
                ->andWhere('r.czy_archiwalny  IS NULL OR r.czy_archiwalny = 0')
                ->andWhere('r.date_start IS NOT NULL')
                ->orderBy('r.date_start', 'ASC')
            ; 
        }
       
    }

   

}
