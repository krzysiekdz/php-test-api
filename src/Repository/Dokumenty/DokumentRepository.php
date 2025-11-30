<?php

namespace App\Repository\Dokumenty;

use App\Repository\BaseRepository;

use App\Entity\Dokumenty\Dokument;
use Doctrine\Persistence\ManagerRegistry;


class DokumentRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Dokument::class);
    }

}
