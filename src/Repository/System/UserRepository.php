<?php

namespace App\Repository\System;

use App\Repository\BaseRepository;

use App\Entity\System\User;
use Doctrine\Persistence\ManagerRegistry;


class UserRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

}
