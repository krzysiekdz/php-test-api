<?php

namespace App\Entity\Inwentarz\Params;

use App\Entity\BaseEntity;
use App\Entity\Inwentarz\Sprzet;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity] 
#[Table(name: 't_sprzet_params_str')]
class SprzetParamsString extends BaseEntity
{
    use tParams;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ps1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ps2 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ps3 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ps4 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ps5 = null;

    
    #[ORM\ManyToOne(inversedBy: 'pstr')]
    private ?Sprzet $sprzet = null;


    public function __construct()
    {
    }

    protected function getClass(): string
    {
        return self::class;
    }

    public function getPs1(): ?string
    {
        return $this->ps1;
    }

    public function setPs1(?string $ps1): static
    {
        $this->ps1 = $ps1;

        return $this;
    }

    public function getPs2(): ?string
    {
        return $this->ps2;
    }

    public function setPs2(?string $ps2): static
    {
        $this->ps2 = $ps2;

        return $this;
    }

    public function getPs3(): ?string
    {
        return $this->ps3;
    }

    public function setPs3(?string $ps3): static
    {
        $this->ps3 = $ps3;

        return $this;
    }

    public function getPs4(): ?string
    {
        return $this->ps4;
    }

    public function setPs4(?string $ps4): static
    {
        $this->ps4 = $ps4;

        return $this;
    }

    public function getPs5(): ?string
    {
        return $this->ps5;
    }

    public function setPs5(?string $ps5): static
    {
        $this->ps5 = $ps5;

        return $this;
    }
}