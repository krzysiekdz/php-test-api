<?php

namespace App\Repository\System;

use App\Entity\System\License;
use App\Repository\BaseRepository;

use Doctrine\Persistence\ManagerRegistry;


class LicenseRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, License::class);
    }

}
