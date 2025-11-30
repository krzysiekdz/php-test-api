<?php

namespace App\Repository\Finanse;

use App\Repository\BaseRepository;
use App\Entity\Finanse\SkladkaInfo;
use Doctrine\Persistence\ManagerRegistry;


class SkladkaInfoRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SkladkaInfo::class);
    }

}
