<?php

namespace App\Repository\Inwentarz;

use App\Repository\BaseRepository;

use App\Entity\Inwentarz\Sprzet;
use App\Entity\System\Jednostka;
use App\Service\SprzetLokalizacjeService;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\Persistence\ManagerRegistry;


class SprzetRepository extends BaseRepository
{

    protected array $sort = [
        'nazwa' => 'r.nazwa',
    ];

    public function __construct(ManagerRegistry $registry, protected SprzetLokalizacjeService $lokalizacjeService)
    {
        parent::__construct($registry, Sprzet::class);
    }

    public function getSprzet(Jednostka $jednostka, int $id): ?Sprzet {
        return $this->findOneBy([
            'jednostka' => $jednostka, 'id' => $id
        ]);
    }

    public function getSprzet_Test(int $jednostka, int $id): ?Sprzet {
        return $this->findOneBy([
            'jednostka' => $jednostka, 'id' => $id
        ]);
    }

    public function getSprzetWiele(Jednostka $jednostka, array $ids): array {
        $qb = $this->getEntityManager()->createQueryBuilder();
        $qb->select('r')
            ->from( $this->entityClass, 'r' )
            ->where('r.jednostka = :j')
            ->setParameter('j', $jednostka)
            ->andWhere('r.id IN (:ids)')
            ->setParameter('ids', $ids)
            ->orderBy('r.id','DESC')
            ;
        return $qb->getQuery()->getResult();
    }

    //do search oraz orderBy tez powinny byc przekazane criteria; zrobic jako pole protected?
    protected function listSearch(QueryBuilder &$qb): Orx {
        return $qb->expr()->orX(
            $qb->expr()->like("r.nazwa", ':search'),
            $qb->expr()->like("r.nr_inwent", ':search'),
            $qb->expr()->like("r.nr_seryjny", ':search'),
            $qb->expr()->like("r.opis_dodatkowy", ':search'),
            $qb->expr()->like("r.model", ':search'),
            $qb->expr()->like("r.producent", ':search'),
            $qb->expr()->like("r.barcode", ':search'),
            $qb->expr()->like("r.custom_barcode", ':search'),
        );
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        //brak dodatkowych parametrow - standardowe zapytanie
    
        //w zależności od przesłanego paramteru (magazyn|pojazd|strazak), doklejany jest odpowiedni left join
        //w tej chwili kazdy sprzet moze sie pojawic tylko raz na liscie - ale gdy dodamy skrytki, bedzie mogl wystapic wiele razy na liscie
        //nalezy wtedy odwolywac sie do innego repository 
        //czyli nie da sie tego obsluzyc filtrami (dałoby sie, ale bez skrytek)
        if( !empty( $criteria['#.magazyn'] ) ) {
            // $qb->select(['r', 'ms'])
            $qb->addSelect('ms')
                ->leftJoin('App\Entity\Inwentarz\MagazynSprzet', 'ms', 'WITH',  
                    $qb->expr()->andX( 'r.id = ms.sprzet', 'ms.magazyn = :magazyn' ) 
                )
                ->setParameter('magazyn', (int)$criteria['#.magazyn'])
            ;    
            if( !empty( $criteria['#.non_zero'] )  && $criteria['#.non_zero'] ) {
                $qb->andWhere( $qb->expr()->gt('ms.ilosc', '0') );
            }
        }
        else if( !empty( $criteria['#.pojazd'] ) ) {
            // $qb->select(['r', 'ps'])
            $qb->addSelect('ps')
                ->leftJoin('App\Entity\Inwentarz\PojazdSprzet', 'ps', 'WITH',  
                    $qb->expr()->andX( 'r.id = ps.sprzet', 'ps.pojazd = :pojazd' ) 
                )
                ->setParameter('pojazd', (int)$criteria['#.pojazd'])
            ;    
            if( !empty( $criteria['#.non_zero'] )  && $criteria['#.non_zero'] ) {
                $qb->andWhere( $qb->expr()->gt('ps.ilosc', '0') );
            }
        }
        else if( !empty( $criteria['#.strazak'] ) ) {
            // $qb->select(['r', 'ss'])
            $qb->addSelect('ss')
                ->leftJoin('App\Entity\Inwentarz\StrazakSprzet', 'ss', 'WITH',  
                    $qb->expr()->andX( 'r.id = ss.sprzet', 'ss.strazak = :strazak' ) 
                )
                ->setParameter('strazak', (int)$criteria['#.strazak'])
            ;    
            if( !empty( $criteria['#.non_zero'] )  && $criteria['#.non_zero'] ) {
                $qb->andWhere( $qb->expr()->gt('ss.ilosc', '0') );
            }
        }

        self::filterByLocations($qb, $criteria, 'r.id', $this->lokalizacjeService);
        self::filterByCategory($qb, $criteria, 'r.id');
    }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
        $qb->orderBy('r.data_wpr', 'DESC'); 
        $qb->addOrderBy('r.id', 'DESC');
        return true;
    }

    public static function filterByLocations(QueryBuilder &$qb, array $criteria, string $joinField, SprzetLokalizacjeService $lokalizacjeService) {
        if( !empty( $criteria['#.id_lokalizacja'] ) ) {
            $id_loc = (int)$criteria['#.id_lokalizacja'];
            if( $id_loc <= 0 ) return; //nie ma takiej lokalizacji
            $locations = $lokalizacjeService->getChildrenLocations($id_loc, $criteria['jednostka']);

            $qb->join('App\Entity\Inwentarz\SprzetWLokalizacji', 'sl', 'WITH',  
                    $qb->expr()->andX( "$joinField = sl.sprzet", 'sl.lokalizacja IN (:lok)' ) 
                )
                ->setParameter('lok', $locations)
            ;    
        }
    }

    public static function filterByCategory(QueryBuilder &$qb, array $criteria, string $joinField = 'r.id') {
        if( empty( $criteria['#.kat1'] ) ) return;

        $k1 = $criteria['#.kat1'];
        $k2 = !empty( $criteria['#.kat2'] ) ? $criteria['#.kat2'] : null;
        $k3 = !empty( $criteria['#.kat3'] ) ? $criteria['#.kat3'] : null;
        $k4 = !empty( $criteria['#.kat4'] ) ? $criteria['#.kat4'] : null;
        $k5 = !empty( $criteria['#.kat5'] ) ? $criteria['#.kat5'] : null;
        $k6 = !empty( $criteria['#.kat6'] ) ? $criteria['#.kat6'] : null;

        $params = ['sk.k1 = :k1'];
        if($k2 != null) {
            $params[] = 'sk.k2 = :k2';
            $qb->setParameter('k2', $k2);
        }
        if($k3 != null) {
            $params[] = 'sk.k3 = :k3';
            $qb->setParameter('k3', $k3);
        }
        if($k4 != null) {
            $params[] = 'sk.k4 = :k4';
            $qb->setParameter('k4', $k4);
        }
        if($k5 != null) {
            $params[] = 'sk.k5 = :k5';
            $qb->setParameter('k5', $k5);
        }
        if($k6 != null) {
            $params[] = 'sk.k6 = :k6';
            $qb->setParameter('k6', $k6);
        }

        $qb->join('App\Entity\Inwentarz\Params\SprzetKategorie', 'sk', 'WITH',  
                $qb->expr()->andX( "$joinField = sk.sprzet", ...$params) 
            )
            ->setParameter('k1', $k1)
        ;    
        
    }
}
