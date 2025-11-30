<?php

namespace App\Repository\Dokumenty;

use App\Repository\BaseRepository;

use App\Entity\Dokumenty\CommonAttach;
use Doctrine\Persistence\ManagerRegistry;


class CommonAttachRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CommonAttach::class);
    }

}
