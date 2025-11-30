<?php

namespace App\Repository\WydrukKonfig;

use App\Entity\BaseEntity;
use App\Entity\System\Jednostka;
use App\Repository\BaseRepository;

abstract class WydrukKonfigRepo extends BaseRepository
{
    public function getKonfig(Jednostka $jednostka, BaseEntity $doc = null): ?BaseEntity {
        return $this->findOneBy(['jednostka' => $jednostka]);
    }
}
