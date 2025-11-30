<?php 

namespace App\Entity;

use App\Util\ApiNoCreateUpdate;
use Doctrine\ORM\Mapping as ORM;

trait tWartosci {
   
    #[ORM\Column]
    #[ApiNoCreateUpdate]
    private ?float $wartosc_n = 0;

    #[ORM\Column]
    #[ApiNoCreateUpdate]
    private ?float $wartosc_v = 0;

    #[ORM\Column]
    #[ApiNoCreateUpdate]
    private ?float $wartosc_b = 0;


    public function getWartoscN(): ?float
    {
        return (float) $this->wartosc_n;
    }

    public function setWartoscN(float $wartosc_n): static
    {
        $this->wartosc_n = $wartosc_n;

        return $this;
    }

    public function getWartoscV(): ?float
    {
        return (float) $this->wartosc_v;
    }

    public function setWartoscV(float $wartosc_v): static
    {
        $this->wartosc_v = $wartosc_v;

        return $this;
    }

    public function getWartoscB(): ?float
    {
        return (float) $this->wartosc_b;
    }

    public function setWartoscB(float $wartosc_b): static
    {
        $this->wartosc_b = $wartosc_b;

        return $this;
    }

    
}