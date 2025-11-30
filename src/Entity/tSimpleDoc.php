<?php 

namespace App\Entity;

use App\Entity\Strazak\Strazak;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use App\Util\ApiNoCreateUpdate;
use Doctrine\ORM\Mapping\JoinColumn;
use App\Entity\System\Dict;

trait tSimpleDoc {

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numer = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_wystawienia = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $miejsce_wystawienia = null;
   
    #[ORM\Column(nullable: true)]
    private ?float $wartosc_n = null;

    #[ORM\Column(nullable: true)]
    private ?float $wartosc_v = null;

    #[ORM\Column(nullable: true)]
    private ?float $wartosc_b = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $waluta = null;

    #[ORM\Column(nullable: true)]
    private ?float $kurs = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_kurs = null;

    #[ORM\ManyToOne]
    #[JoinColumn(referencedColumnName: 'ident')]
    #[ApiNoCreateUpdate]
    private ?Dict $forma_platnosci = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $uwagi = null;

    #[ORM\ManyToOne]
    private ?Strazak $opiekun = null;

    public function getNumer(): ?string
    {
        return $this->numer;
    }

    public function setNumer(?string $numer): static
    {
        $this->numer = $numer;

        return $this;
    }

    public function getDataWystawienia(): ?\DateTimeInterface
    {
        return $this->data_wystawienia;
    }

    public function setDataWystawienia(?\DateTimeInterface $data_wystawienia): static
    {
        $this->data_wystawienia = $data_wystawienia;

        return $this;
    }

    public function getMiejsceWystawienia(): ?string
    {
        return $this->miejsce_wystawienia;
    }

    public function setMiejsceWystawienia(?string $miejsce_wystawienia): static
    {
        $this->miejsce_wystawienia = $miejsce_wystawienia;

        return $this;
    }

    public function getWartoscN(): ?float
    {
        return $this->wartosc_n;
    }

    public function setWartoscN(?float $wartosc_n): static
    {
        $this->wartosc_n = $wartosc_n;

        return $this;
    }

    public function getWartoscV(): ?float
    {
        return $this->wartosc_v;
    }

    public function setWartoscV(?float $wartosc_v): static
    {
        $this->wartosc_v = $wartosc_v;

        return $this;
    }

    public function getWartoscB(): ?float
    {
        return $this->wartosc_b;
    }

    public function setWartoscB(?float $wartosc_b): static
    {
        $this->wartosc_b = $wartosc_b;

        return $this;
    }

    public function getWaluta(): ?string
    {
        return $this->waluta;
    }

    public function setWaluta(?string $waluta): static
    {
        $this->waluta = $waluta;

        return $this;
    }

    public function getKurs(): ?float
    {
        return $this->kurs;
    }

    public function setKurs(?float $kurs): static
    {
        $this->kurs = $kurs;

        return $this;
    }

    public function getDataKurs(): ?\DateTimeInterface
    {
        return $this->data_kurs;
    }

    public function setDataKurs(?\DateTimeInterface $data_kurs): static
    {
        $this->data_kurs = $data_kurs;

        return $this;
    }

    public function getFormaPlatnosci(): ?Dict
    {
        return $this->forma_platnosci;
    }

    public function setFormaPlatnosci(?Dict $forma_platnosci): static
    {
        $this->forma_platnosci = $forma_platnosci;

        return $this;
    }

    public function getUwagi(): ?string
    {
        return $this->uwagi;
    }

    public function setUwagi(string $uwagi): static
    {
        $this->uwagi = $uwagi;

        return $this;
    }

    public function getOpiekun(): ?Strazak
    {
        return $this->opiekun;
    }

    public function setOpiekun(?Strazak $opiekun): static
    {
        $this->opiekun = $opiekun;

        return $this;
    }

    
}