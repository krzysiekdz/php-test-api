<?php 

namespace App\Entity\Strazak;

use App\Entity\System\Dict;
use App\Util\ApiNoCreateUpdate;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;

trait tDaneStrazackie  {

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numer_legitymacji = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_wstapienia = null;

    public static $rodzaje = [1, 2, 3, 4]; //1 - zwyczajny, 2 - wspierający, 3 - honorowy , 4 - MDP

    #[ORM\Column(nullable: true)]
    private ?int $rodzaj = null;

    #[ORM\ManyToOne]
    #[JoinColumn(referencedColumnName: 'ident')]
    #[ApiNoCreateUpdate]
    private ?Dict $stopien = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $notatka = null; //dowolna notatka

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $kwalifikacje = null; //opis slowny kwalifikacji

    #[ORM\Column(nullable: true)]
    private ?bool $in_actions = null; //czy uczestniczy w akcjach

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_zakonczenia = null;

    #[ORM\Column(nullable: true)]
    private ?bool $czy_jot = null; //czy nalezy do JOT

    #[ORM\Column(nullable: true)]
    private ?bool $czy_opiekun_mdp = null; 

    #[ORM\ManyToOne]
    #[JoinColumn(referencedColumnName: 'ident')]
    #[ApiNoCreateUpdate]
    private ?Dict $zarzad = null;

    #[ORM\ManyToOne]
    #[JoinColumn(referencedColumnName: 'ident')]
    #[ApiNoCreateUpdate]
    private ?Dict $komisja = null;

    #[ORM\Column(nullable: true)]
    private ?int $wysluga_lat = null;

    // #[ORM\ManyToMany(targetEntity: Dict::class)]
    // #[JoinTable(name: 't_strazak_funkcje')]
    // #[JoinColumn(name: 'strazak_id')]
    // #[InverseJoinColumn(name:'dict_id', referencedColumnName:'ident')]
    // #[ApiNoCreateUpdate]
    // private Collection $funkcje;

    public function getNumerLegitymacji(): ?string
    {
        return $this->numer_legitymacji;
    }

    public function setNumerLegitymacji(?string $numer_legitymacji): static
    {
        $this->numer_legitymacji = $numer_legitymacji;

        return $this;
    }

    public function getDataWstapienia(): ?\DateTimeInterface
    {
        return $this->data_wstapienia;
    }

    public function setDataWstapienia(?\DateTimeInterface $data_wstapienia): static
    {
        $this->data_wstapienia = $data_wstapienia;

        return $this;
    }

    public function getRodzaj(): ?int
    {
        return $this->rodzaj;
    }

    public function isZwyczajny(): bool { return $this->rodzaj == 1; }

    public function isWspierajacy(): bool { return $this->rodzaj == 2; }

    public function isHonorowy(): bool { return $this->rodzaj == 3; }

    public function isMDP(): bool { return $this->rodzaj == 4; }

    public function setRodzaj(?int $rodzaj): static
    {
        if( !in_array( $rodzaj, self::$rodzaje ) ) {
            $rodzaj = self::$rodzaje[0];    
        }
        $this->rodzaj = $rodzaj;

        return $this;
    }

    public function getStopien(): ?Dict
    {
        return $this->stopien;
    }

    public function setStopien(?Dict $stopien): static
    {
        $this->stopien = $stopien;

        return $this;
    }

    public function getNotatka(): ?string
    {
        return $this->notatka;
    }

    public function setNotatka(?string $notatka): static
    {
        $this->notatka = $notatka;

        return $this;
    }

    public function getKwalifikacje(): ?string
    {
        return $this->kwalifikacje;
    }

    public function setKwalifikacje(?string $kwalifikacje): static
    {
        $this->kwalifikacje = $kwalifikacje;

        return $this;
    }

    public function getInActions(): ?bool
    {
        return $this->in_actions;
    }

    public function setInActions(?bool $in_actions): static
    {
        $this->in_actions = $in_actions;

        return $this;
    }

    public function getDataZakonczenia(): ?\DateTimeInterface
    {
        return $this->data_zakonczenia;
    }

    public function setDataZakonczenia(?\DateTimeInterface $data_zakonczenia): static
    {
        $this->data_zakonczenia = $data_zakonczenia;

        return $this;
    }

    public function getCzyJot(): ?bool
    {
        return $this->czy_jot;
    }

    public function setCzyJot(?bool $czy_jot): static
    {
        $this->czy_jot = $czy_jot;

        return $this;
    }

    public function getCzyOpiekunMdp(): ?bool
    {
        return $this->czy_opiekun_mdp;
    }

    public function setCzyOpiekunMdp(?bool $czy_opiekun_mdp): static
    {
        $this->czy_opiekun_mdp = $czy_opiekun_mdp;

        return $this;
    }

    public function getZarzad(): ?Dict
    {
        return $this->zarzad;
    }

    public function setZarzad(?Dict $zarzad): static
    {
        $this->zarzad = $zarzad;

        return $this;
    }

    public function getKomisja(): ?Dict
    {
        return $this->komisja;
    }

    public function setKomisja(?Dict $komisja): static
    {
        $this->komisja = $komisja;

        return $this;
    }

    public function getWyslugaLat(): ?int
    {
        return $this->wysluga_lat;
    }

    public function setWyslugaLat(?int $wysluga_lat): static
    {
        $this->wysluga_lat = $wysluga_lat;

        return $this;
    }



}