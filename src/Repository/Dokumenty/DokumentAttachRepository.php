<?php

namespace App\Repository\Dokumenty;

use App\Repository\BaseRepository;

use App\Entity\Dokumenty\DokumentAttach;
use Doctrine\Persistence\ManagerRegistry;


class DokumentAttachRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DokumentAttach::class);
    }

}
