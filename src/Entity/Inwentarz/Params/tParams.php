<?php 

namespace App\Entity\Inwentarz\Params;

use App\Entity\Inwentarz\Sprzet;
use App\Entity\System\Dict;
use App\Entity\System\Jednostka;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

use function App\Util\asArray;

trait tParams {

     #[ORM\Column(nullable: true)]   
    private ?int $corder = 0;

    #[ORM\Column(length: 256, nullable: true)]
    private ?string $kat = null; //kategoria do jakiej nalezą parametry

    public function getSprzet(): ?Sprzet
    {
        return $this->sprzet;
    }

    public function setSprzet(?Sprzet $sprzet): static
    {
        $this->sprzet = $sprzet;

        return $this;
    }

    public function getCorder(): ?int
    {
        return $this->corder;
    }

    public function setCorder(?int $corder): static
    {
        $this->corder = $corder;

        return $this;
    }

    public function getKat(): ?string
    {
        return $this->kat;
    }

    public function setKat(?string $kat): static
    {
        $this->kat = $kat;

        return $this;
    }
   
}