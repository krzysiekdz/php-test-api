<?php

namespace App\Repository;

use App\Entity\BaseEntity;
use App\Entity\System\Jednostka;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository
 *
 * @method BaseEntity|null find($id, $lockMode = null, $lockVersion = null)
 * @method BaseEntity|null findOneBy(array $criteria, array $orderBy = null)
 * @method BaseEntity[]    findAll()
 * @method BaseEntity[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BaseRepository extends ServiceEntityRepository
{

    protected string $entityClass;
    protected array $sort = [];
    protected bool $preventOrderBy = false;
    // protected string $tableName = '';

    public function __construct(ManagerRegistry $registry, string $entityClass = '')
    {
        parent::__construct($registry, $entityClass);
        $this->entityClass = $entityClass;
        // $this->tableName = $this->getEntityManager()->getClassMetadata( $entityClass )->getTableName();
    }

    public function getEntityClass(): string { return $this->entityClass; }

    protected function isJednostkaMember(): bool { return true; }

    public function save(BaseEntity $entity, bool $flush = false): void
    {
        if( $entity->getId() == null ) { $entity->beforeInsertToDb(); }
        else { $entity->beforeUpdateToDb(); }

        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(BaseEntity $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function flush() {
        $this->getEntityManager()->flush();
    }

    public function refresh(BaseEntity $entity) {
        $this->getEntityManager()->refresh( $entity );
    }

    public function detach(BaseEntity $entity) {
        $this->getEntityManager()->detach( $entity );
    }

    protected function modifyGetOneQuery(QueryBuilder &$qb, array $criteria) {
        if( !$this->isJednostkaMember() ) return;
        $qb
            ->andWhere('r.jednostka = :jednostka' )
            ->setParameter('jednostka', $criteria['jednostka'])
            ;
    }

    public function getOne(Jednostka $jednostka, int $id): mixed {
        $qb = $this->getEntityManager()->createQueryBuilder();

        $qb->select('r')
            ->from( $this->entityClass, 'r' )
            ->where('r.id = :id')
            ->setParameter('id', $id)
            ->setMaxResults(1)
        ;
        // $this->modifyGetOneQuery( $qb, ['jednostka' => $jednostka->getId(), 'id' => $id] );
        $this->modifyGetOneQuery( $qb, ['jednostka' => $jednostka, 'id' => $id] );

        return $qb->getQuery()->getOneOrNullResult();
        // $jf = $this->getJednostkaField();
        // return $this->findOneBy([
        //     $jf => $jednostka, 'id' => $id
        // ]);
    }

    public function list(int $offset = 0, int $limit = 10, string $orderBy = '', string $search = '', array $criteria = []) {
        $qb = $this->getEntityManager()->createQueryBuilder();

        $qb->select('r')
            ->from( $this->getEntityName(), 'r' )
            // ->from( $this->entityClass, 'r' )
            // ->where()
        ;

        if( $search ) {
            $searchCond = $this->listSearch( $qb );
            if( $searchCond ) {
                $qb
                ->andWhere( $searchCond )
                ->setParameter('search', '%'.trim($search).'%');
            }
        }

        //filters
        foreach($criteria as $ckey => $cval) {
            $key = $ckey;
            $prefix = 'r';
            $dot = strpos($ckey, '.');
            if( $dot !== false ) {
                $prefix = substr( $ckey, 0, $dot );
                $key = substr( $ckey, $dot+1 );
            }
            if( $prefix == '#' ) { //custom special filters
                $this->listSpecialFilters( $qb, $key, $cval );
            }
            else {
                $pkey = "$prefix.$key";
                $qb
                ->andWhere( "$pkey = :$key" )
                ->setParameter( $key, $cval );
            }
            
        }
        
        $this->modifyListQB( $qb, $criteria );

        //niepokazywanie usunietych rekordow ( sys_field >= 100 to rekord do usuniecia )
        $qb
            ->andWhere( "(r.sys_field IS NULL) OR (r.sys_field < 100)" );

        $qb2 = clone $qb;
        $count = $qb2->select('count(r.id)')->getQuery()->getSingleScalarResult();

        //orderBy
        if( !$this->preventOrderBy ) {
            $o = explode('#', trim( $orderBy ));
            $o1 = $o[0] ?? ''; //pole po jakim sortujemy
            $o2 = $o[1] ?? '';//desc lub asc
            $ord = ($o2 == 'desc' ) ? 'desc' : 'asc';
            if( !$o1 || !$o2 || !$this->listOrderBy( $qb, $o1, $ord ) ) {
                if( !$this->defaultOrderBy(  $qb, $criteria) ) {
                    $qb->orderBy('r.id', 'DESC');
                }
            }
        }
       

        $query = $qb
            ->setFirstResult( $offset )
            ->setMaxResults( $limit )
            ->getQuery()
            ;

        // print( $qb->getDQL() ); exit;
    
        return [ 0 => $query->getResult(), 1 => $count ];
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) { }

    protected function defaultOrderBy(QueryBuilder &$qb, array $criteria) { 
        return false;
    }

    protected function listOrderBy(QueryBuilder &$qb, string $field, string $order): bool
    {
        if( !isset( $this->sort[ $field ] ) ) return false;
        $qb->orderBy( $this->sort[ $field ] , $order);
        return true;
    }

    protected function listSearch(QueryBuilder &$qb): Orx|null { return null; }

    protected function listSpecialFilters(QueryBuilder &$qb, string $fname, mixed $fval) {}

}
