<?php

namespace App\Repository\System;

use App\Repository\BaseRepository;

use App\Entity\System\Session;
use Doctrine\Persistence\ManagerRegistry;


class SessionRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Session::class);
    }

}
