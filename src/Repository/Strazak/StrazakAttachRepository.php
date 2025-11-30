<?php

namespace App\Repository\Strazak;

use App\Entity\Strazak\Strazak;
use App\Entity\Strazak\StrazakAttach;
use App\Entity\System\Jednostka;
use App\Repository\AttachmentRepo;
use App\Service\TokenService;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Query\Expr\Orx;
use Doctrine\Persistence\ManagerRegistry;

use function App\Util\getAttachUrl;
use function App\Util\getAttachUrl2;

class StrazakAttachRepository extends AttachmentRepo
{

    public function __construct(ManagerRegistry $registry,
        protected TokenService $tokenService,
    )
    {
        parent::__construct($registry, StrazakAttach::class);
    }
    
    protected function listSearch(QueryBuilder &$qb): Orx {
        return $qb->expr()->orX(
            $qb->expr()->like("CONCAT(s.imie, ' ', s.nazwisko)", ':search'),
            $qb->expr()->like("CONCAT(s.nazwisko, ' ', s.imie)", ':search'),
            $qb->expr()->like("r.name", ':search'),
            $qb->expr()->like("r.ext", ':search'),
        );
    }

    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb->join('r.strazak', 's'); 
    }

    protected function listOrderBy(QueryBuilder &$qb, string $field, string $order): bool {
        $sort = [
            'name' => 'r.name',
        ];
        if( !isset( $sort[ $field ] ) ) return false;
        $qb->orderBy( $sort[ $field ] , $order);
        return true;
    }

    // public function getStrazakImg(Strazak $strazak, int $w, int $h): ?StrazakAttach {
    //     /** @var StrazakAttach */ $attach = $this->findOneBy(['strazak'=> $strazak, 'type' => 1, 'status' => 2]);
    //     if( $attach ) {
    //         $attach->setUrl( getAttachUrl( $this->tokenService->getToken(), ATTACH_STRAZAK, $attach->getHash(), w: $w, h: $h ) );
    //     }

    //     return $attach;
    // }

    //glowne zdjecie => type=1; inne zalaczniki => type = 2
    public function getStrazakImg(Strazak $strazak, int $mode): ?string {
        /** @var StrazakAttach */ $attach = $this->findOneBy(['strazak'=> $strazak, 'type' => 1, 'status' => 2]);
        if( $attach ) {
            return getAttachUrl2( $this->tokenService->getToken(), ATTACH_STRAZAK, $attach->getHash(), mode: $mode );
        }

        return '';
    }

    public function getOneByHash(Jednostka $jednostka, string $hash): mixed {
        $qb = $this->getEntityManager()->createQueryBuilder();

        $qb->select('r')
            ->from( $this->entityClass, 'r' )
            ->where('r.hash = :hash')
            ->setParameter('hash', $hash)
            ->join('r.strazak', 's')
            ->andWhere('s.jednostka = :jednostka')
            ->setParameter('jednostka', $jednostka)
            ->andWhere('r.status = 2')
            ->setMaxResults(1)
        ;
        return $qb->getQuery()->getOneOrNullResult();
    }

}
