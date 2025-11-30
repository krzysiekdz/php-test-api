<?php

namespace App\Repository\System;

use App\Entity\System\Settings;
use App\Repository\BaseRepository;

use Doctrine\Persistence\ManagerRegistry;

class SettingsRepository extends BaseRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Settings::class);
    }

}
