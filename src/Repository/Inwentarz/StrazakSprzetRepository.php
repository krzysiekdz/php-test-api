<?php

namespace App\Repository\Inwentarz;

use App\Entity\Inwentarz\Sprzet;
use App\Repository\BaseRepository;

use App\Entity\Inwentarz\StrazakSprzet;
use App\Entity\Strazak\Strazak;
use App\Service\SprzetLokalizacjeService;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

use function PHPUnit\Framework\isEmpty;

class StrazakSprzetRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry, protected SprzetLokalizacjeService $lokalizacjeService)
    {
        parent::__construct($registry, StrazakSprzet::class);
    }

    protected function listSearch(QueryBuilder &$qb): Orx { 
        return $qb->expr()->orX(
            $qb->expr()->like("sp.nazwa", ':search'),
            $qb->expr()->like("sp.nr_inwent", ':search'),
            $qb->expr()->like("sp.producent", ':search'),
            $qb->expr()->like("sp.nr_seryjny", ':search'),
            $qb->expr()->like("sp.opis_dodatkowy", ':search'),
            $qb->expr()->like("sp.model", ':search'),
            $qb->expr()->like("sp.barcode", ':search'),
            $qb->expr()->like("sp.custom_barcode", ':search'),
            $qb->expr()->like("s.imie", ':search'),
            $qb->expr()->like("s.nazwisko", ':search'),
            $qb->expr()->like("r.uwagi", ':search'),
        );
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        if(isset($criteria['#.v3'])) { // w nowy sposob
            $qb
            ->join('r.strazak', 's') 
            ->join('r.sprzet', 'sp');

            SprzetRepository::filterByLocations($qb, [...$criteria, 'jednostka' => $criteria['s.jednostka']], 'sp.id', $this->lokalizacjeService);
            SprzetRepository::filterByCategory($qb, $criteria, 'sp.id');
        }
        else { //po staremu
            $qb
            ->join('r.strazak', 's') 
            ->join('r.sprzet', 'sp')
            ->leftJoin('r.magazyn', 'm')
            ->andWhere($qb->expr()->gt('r.ilosc', 0))
            // ->andWhere("s.jednostka = :j")
            // ->setParameter('j', $criteria['#.jednostka'])
            ;

            if( !empty($criteria['#.strazak']) && $criteria['#.strazak'] > 0) {
                $qb
                ->andWhere('r.strazak = :strazak')
                ->setParameter('strazak', $criteria['#.strazak']);
            }

            if(empty($criteria['#.noMagazynSprzetJoin'])) {
                $qb
                ->addSelect('ms')
                ->leftJoin(
                    'App\Entity\Inwentarz\MagazynSprzet', 
                    'ms', 
                    'WITH',  
                    'ms.magazyn = r.magazyn AND ms.sprzet = r.sprzet',
                );
            }
        }
    }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
        // $qb->orderBy('s.nazwisko', 'ASC');
        // $qb->addOrderBy('s.imie', 'ASC');

        $qb->orderBy('r.data_wydania', 'DESC');
        // $qb->addOrderBy('r.data_op', 'DESC');
        $qb->addOrderBy('r.id', 'DESC');
        return true;
    }

    public function getRelations(Sprzet $sprzet): array {
        return $this->findBy(['sprzet' => $sprzet]);
    }

    public function getStrazakRelations(Strazak $item): array {
        return $this->findBy(['strazak' => $item]);
    }

    
}
