<?php

namespace App\Repository\Inwentarz;

use App\Entity\Inwentarz\Sprzet;
use App\Entity\Inwentarz\SprzetAttach;
use App\Entity\System\Jednostka;
use App\Repository\AttachmentRepo;
use App\Service\TokenService;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

use function App\Util\getAttachUrl2;

class SprzetAttachRepository extends AttachmentRepo
{

    public function __construct(ManagerRegistry $registry,
        protected TokenService $tokenService,
    )
    {
        parent::__construct($registry, SprzetAttach::class);
    }
    
    protected function modifyListQB(QueryBuilder &$qb, array $criteria) {
        $qb->join('r.sprzet', 'sp'); 
    }

    //glowne zdjecie => type=1; pozostałe zdjecia => type = 2; inne zalaczniki => type = 3
    public function getSprzetMainImgUrl(Sprzet $sprzet, int $mode): ?string {
        /** @var SprzetAttach */ $attach = $this->findOneBy(['sprzet'=> $sprzet, 'type' => 1, 'status' => 2]);
        if( $attach ) {
            return getAttachUrl2( $this->tokenService->getToken(), ATTACH_SPRZET, $attach->getHash(), mode: $mode );
        }

        return '';
    }

    public function getOneByHash(Jednostka $jednostka, string $hash): mixed {
        $qb = $this->getEntityManager()->createQueryBuilder();

        $qb->select('r')
            ->from( $this->entityClass, 'r' )
            ->where('r.hash = :hash')
            ->setParameter('hash', $hash)
            ->join('r.sprzet', 'sp')
            ->andWhere('sp.jednostka = :jednostka')
            ->setParameter('jednostka', $jednostka)
            ->andWhere('r.status = 2')
            ->setMaxResults(1)
        ;
        return $qb->getQuery()->getOneOrNullResult();
    }

}
