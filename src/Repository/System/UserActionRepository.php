<?php

namespace App\Repository\System;

use App\Repository\BaseRepository;

use App\Entity\System\UserAction;
use Doctrine\Persistence\ManagerRegistry;


class UserActionRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, UserAction::class);
    }

}
