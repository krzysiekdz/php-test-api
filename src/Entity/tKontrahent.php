<?php

namespace App\Entity;

use App\Entity\tAddress;
use App\Entity\tAddress2;
use App\Entity\tContact;
use Doctrine\ORM\Mapping as ORM;

trait tKontrahent {
    
    use tAddress;
    use tAddress2;
    use tContact;

    #[ORM\Column(length: 255)]
    private ?string $nazwa = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nip = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_konta = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nazwa_banku = null;

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getNip(): ?string
    {
        return $this->nip;
    }

    public function setNip(?string $nip): static
    {
        $this->nip = $nip;

        return $this;
    }

    public function getNrKonta(): ?string
    {
        return $this->nr_konta;
    }

    public function setNrKonta(?string $nr_konta): static
    {
        $this->nr_konta = $nr_konta;

        return $this;
    }

    public function getNazwaBanku(): ?string
    {
        return $this->nazwa_banku;
    }

    public function setNazwaBanku(?string $nazwa_banku): static
    {
        $this->nazwa_banku = $nazwa_banku;

        return $this;
    }
    
}