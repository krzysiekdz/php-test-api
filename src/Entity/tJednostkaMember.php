<?php 

namespace App\Entity;

use App\Entity\System\Jednostka;
use Doctrine\ORM\Mapping as ORM;

trait tJednostkaMember {

    #[ORM\ManyToOne()]
    #[ORM\JoinColumn(nullable: true)]
    private ?Jednostka $jednostka = null; //jednostka do jakiej nalezy rekord

    public function getJednostka(): ?Jednostka
    {
        return $this->jednostka;
    }

    public function setJednostka(?Jednostka $jednostka): static
    {
        $this->jednostka = $jednostka;

        return $this;
    }

    public function czyNalezyDoJednostki(?Jednostka $jednostka):bool {
        return $this->jednostka->getId() == $jednostka?->getId();
    }
}