<?php

namespace App\Repository\Inwentarz;

use App\Entity\Inwentarz\Params\SprzetKategorie;
use App\Entity\Inwentarz\Sprzet;
use App\Repository\BaseRepository;

use App\Entity\System\Jednostka;
use Doctrine\Persistence\ManagerRegistry;

class SprzetKategorieRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SprzetKategorie::class);
    }

    public function getKategoria(Sprzet $sprzet, int $id): ?SprzetKategorie {
        return $this->findOneBy([
            'sprzet' => $sprzet, 'id' => $id
        ]);
    }

}
