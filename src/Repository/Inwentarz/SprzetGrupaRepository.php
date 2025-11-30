<?php

namespace App\Repository\Inwentarz;

use App\Entity\Inwentarz\SprzetGrupa;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SprzetGrupa>
 *
 * @method SprzetGrupa|null find($id, $lockMode = null, $lockVersion = null)
 * @method SprzetGrupa|null findOneBy(array $criteria, array $orderBy = null)
 * @method SprzetGrupa[]    findAll()
 * @method SprzetGrupa[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SprzetGrupaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SprzetGrupa::class);
    }

    public function save(SprzetGrupa $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(SprzetGrupa $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

//    /**
//     * @return SprzetGrupa[] Returns an array of SprzetGrupa objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('s.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?SprzetGrupa
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
