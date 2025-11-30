<?php

namespace App\Repository\Wyjazdy;

use App\Entity\Wyjazdy\WyjazdAttach;
use App\Repository\AttachmentRepo;
use Doctrine\Persistence\ManagerRegistry;


class WyjazdAttachRepository extends AttachmentRepo
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WyjazdAttach::class);
    }

}
