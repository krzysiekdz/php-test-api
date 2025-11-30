<?php 

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

trait tAddress  {

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $miejscowosc = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ulica = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_budynku = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $kod_pocztowy = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $poczta = null;

    public function getMiejscowosc(): ?string
    {
        return $this->miejscowosc;
    }

    public function setMiejscowosc(?string $miejscowosc): static
    {
        $this->miejscowosc = $miejscowosc;

        return $this;
    }

    public function getUlica(): ?string
    {
        return $this->ulica;
    }

    public function setUlica(?string $ulica): static
    {
        $this->ulica = $ulica;

        return $this;
    }

    public function getNrBudynku(): ?string
    {
        return $this->nr_budynku;
    }

    public function setNrBudynku(?string $nr_budynku): static
    {
        $this->nr_budynku = $nr_budynku;

        return $this;
    }

    public function getKodPocztowy(): ?string
    {
        return $this->kod_pocztowy;
    }

    public function setKodPocztowy(?string $kod_pocztowy): static
    {
        $this->kod_pocztowy = $kod_pocztowy;

        return $this;
    }

    public function getPoczta(): ?string
    {
        return $this->poczta;
    }

    public function setPoczta(?string $poczta): static
    {
        $this->poczta = $poczta;

        return $this;
    }

    //kod pocztowy, poczta, miejscowosc (jesli rozna od poczta), ulica, nr budynku 
    public function getAddressAsString(): string {
        $res = '';
        if( $this->kod_pocztowy ) { $res .= $this->kod_pocztowy; }
        if( $this->poczta ) { if($res) $res.=' '; $res .= "$this->poczta, "; }
        if( $this->miejscowosc ) { if($res && $this->miejscowosc !== $this->poczta) $res.=", $this->miejscowosc";  }
        if( $this->ulica ) { if($res) $res.=' '; $res .= $this->ulica; }
        if( $this->nr_budynku ) { if($res) $res.=' '; $res .= $this->nr_budynku; }
        return $res;
    }

}