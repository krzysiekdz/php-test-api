<?php 

namespace App\Entity\Wyjazdy;

use App\Entity\System\Jednostka;
use App\Entity\tDateTime;

trait tWyjazdRel  {

    public function czyNalezyDoJednostki(?Jednostka $jednostka):bool {
        return $this->wyjazd?->czyNalezyDoJednostki($jednostka) ?? false;
    }
}