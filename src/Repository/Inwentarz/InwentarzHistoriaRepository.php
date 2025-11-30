<?php

namespace App\Repository\Inwentarz;

use App\Repository\BaseRepository;
use App\Entity\Inwentarz\InwentarzHistoria;
use Doctrine\Persistence\ManagerRegistry;


class InwentarzHistoriaRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, InwentarzHistoria::class);
    }

}
