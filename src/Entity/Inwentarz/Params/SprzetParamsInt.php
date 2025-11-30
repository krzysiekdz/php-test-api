<?php

namespace App\Entity\Inwentarz\Params;

use App\Entity\BaseEntity;
use App\Entity\Inwentarz\Sprzet;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity]
#[Table(name: 't_sprzet_params_int')]
class SprzetParamsInt extends BaseEntity
{
    use tParams;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $pi1 = null;

    #[ORM\Column(nullable: true)]
    private ?int $pi2 = null;

    #[ORM\Column(nullable: true)]
    private ?int $pi3 = null;

    #[ORM\Column(nullable: true)]
    private ?int $pi4 = null;

    #[ORM\Column(nullable: true)]
    private ?int $pi5 = null;


    #[ORM\ManyToOne(inversedBy: 'pint')] 
    private ?Sprzet $sprzet = null;


    public function __construct()
    {
    }

    protected function getClass(): string
    {
        return self::class;
    }

    public function getPi1(): ?int
    {
        return $this->pi1;
    }

    public function setPi1(?int $pi1): static
    {
        $this->pi1 = $pi1;

        return $this;
    }

    public function getPi2(): ?int
    {
        return $this->pi2;
    }

    public function setPi2(?int $pi2): static
    {
        $this->pi2 = $pi2;

        return $this;
    }

    public function getPi3(): ?int
    {
        return $this->pi3;
    }

    public function setPi3(?int $pi3): static
    {
        $this->pi3 = $pi3;

        return $this;
    }

    public function getPi4(): ?int
    {
        return $this->pi4;
    }

    public function setPi4(?int $pi4): static
    {
        $this->pi4 = $pi4;

        return $this;
    }

    public function getPi5(): ?int
    {
        return $this->pi5;
    }

    public function setPi5(?int $pi5): static
    {
        $this->pi5 = $pi5;

        return $this;
    }
}