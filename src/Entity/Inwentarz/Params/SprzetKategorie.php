<?php

namespace App\Entity\Inwentarz\Params;

use App\Entity\BaseEntity;
use App\Entity\Inwentarz\Sprzet;
use App\Repository\Inwentarz\SprzetKategorieRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: SprzetKategorieRepository::class)] 
#[Table(name: 't_sprzet_kategorie')]
class SprzetKategorie extends BaseEntity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 256, nullable: true)]
    private ?string $k1 = null;

    #[ORM\Column(length: 256, nullable: true)]
    private ?string $k2 = null;

    #[ORM\Column(length: 256, nullable: true)]
    private ?string $k3 = null;

    #[ORM\Column(length: 256, nullable: true)]
    private ?string $k4 = null;

    #[ORM\Column(length: 256, nullable: true)]
    private ?string $k5 = null;

    #[ORM\Column(length: 256, nullable: true)]
    private ?string $k6 = null;

    #[ORM\Column(length: 256, nullable: true)]
    private ?string $k = null; //kategoria najgłębsza, czyli ostatnia - alternatywny sposób przechowywania kategorii - tylko jedno id kategorii

    #[ORM\ManyToOne(inversedBy: 'kategorie')]
    private ?Sprzet $sprzet = null;


    public function __construct()
    {
    }

    protected function getClass() { return self::class; }

    public function reset(): static
    {
        $this->k1 = null;
        $this->k2 = null;
        $this->k3 = null;
        $this->k4 = null;
        $this->k5 = null;
        $this->k6 = null;
        $this->k = null;

        return $this;
    }


    public function getK1(): ?string
    {
        return $this->k1;
    }

    public function setK1(?string $k1): static
    {
        $this->k1 = $k1;

        return $this;
    }

    public function getK2(): ?string
    {
        return $this->k2;
    }

    public function setK2(?string $k2): static
    {
        $this->k2 = $k2;

        return $this;
    }

    public function getK3(): ?string
    {
        return $this->k3;
    }


    public function setK3(?string $k3): static
    {
        $this->k3 = $k3;

        return $this;
    }

    public function getK4(): ?string
    {
        return $this->k4;
    }

    public function setK4(?string $k4): static
    {
        $this->k4 = $k4;

        return $this;
    }

    public function getK5(): ?string
    {
        return $this->k5;
    }

    public function setK5(?string $k5): static
    {
        $this->k5 = $k5;

        return $this;
    }

    public function getK6(): ?string
    {
        return $this->k6;
    }

    public function setK6(?string $k6): static
    {
        $this->k6 = $k6;

        return $this;
    }

    
    public function getSprzet(): ?Sprzet
    {
        return $this->sprzet;
    }

    public function setSprzet(?Sprzet $sprzet): static
    {
        $this->sprzet = $sprzet;

        return $this;
    }

    public function getK(): ?string
    {
        return $this->k;
    }

    public function setK(?string $k): static
    {
        $this->k = $k;

        return $this;
    }

   
}
