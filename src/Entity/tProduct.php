<?php 

namespace App\Entity;

use App\Entity\System\Dict;
use App\Util\ApiNoCreateUpdate;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;

trait tProduct  {

    use tWartosci;

    #[ORM\Column(length: 255)]
    private ?string $nazwa = null;

    #[ORM\Column(nullable: true)]
    private ?float $cena_n = null;

    #[ORM\Column(nullable: true)]
    private ?float $cena_b = null;

    #[ORM\Column(nullable: true)]
    private ?float $cena_v = null;

    #[ORM\Column(nullable: true)]
    private ?float $stawka_vat = null;

    #[ORM\Column]
    private ?float $ilosc = null;

    #[ORM\ManyToOne]
    #[JoinColumn(referencedColumnName: 'ident')]
    #[ApiNoCreateUpdate]
    private ?Dict $jm = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $symbol = null;

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getCenaN(): ?float
    {
        return (float) $this->cena_n;
    }

    public function setCenaN(?float $cena_n): static
    {
        $this->cena_n = $cena_n;

        return $this;
    }

    public function getCenaB(): ?float
    {
        return (float) $this->cena_b;
    }

    public function setCenaB(?float $cena_b): static
    {
        $this->cena_b = $cena_b;

        return $this;
    }

    public function getCenaV(): ?float
    {
        return (float) $this->cena_v;
    }

    public function setCenaV(?float $cena_v): static
    {
        $this->cena_v = $cena_v;

        return $this;
    }

    public function getStawkaVat(): ?float
    {
        return $this->stawka_vat;
    }

    public function setStawkaVat(?float $stawka_vat): static
    {
        $this->stawka_vat = $stawka_vat;

        return $this;
    }

    public function getIlosc(): ?float
    {
        return (float) $this->ilosc;
    }

    public function setIlosc(float $ilosc): static
    {
        $this->ilosc = $ilosc;

        return $this;
    }

    public function getJm(): ?Dict
    {
        return $this->jm;
    }

    public function setJm(?Dict $jm): static
    {
        $this->jm = $jm;

        return $this;
    }

    public function getSymbol(): ?string
    {
        return $this->symbol;
    }

    public function setSymbol(?string $symbol): static
    {
        $this->symbol = $symbol;

        return $this;
    }

}