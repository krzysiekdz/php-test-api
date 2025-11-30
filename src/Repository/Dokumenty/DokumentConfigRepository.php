<?php

namespace App\Repository\Dokumenty;

use App\Repository\BaseRepository;

use App\Entity\Dokumenty\DokumentConfig;
use Doctrine\Persistence\ManagerRegistry;


class DokumentConfigRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DokumentConfig::class);
    }

}
