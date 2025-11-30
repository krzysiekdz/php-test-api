<?php

namespace App\Entity\Inwentarz\Params;

use App\Entity\BaseEntity;
use App\Entity\Inwentarz\Sprzet;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity] 
#[Table(name: 't_sprzet_params_float')]
class SprzetParamsFloat extends BaseEntity
{
    use tParams;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?float $pf1 = null;

    #[ORM\Column(nullable: true)]
    private ?float $pf2 = null;
    
    #[ORM\Column(nullable: true)]
    private ?float $pf3 = null; 

    #[ORM\Column(nullable: true)]
    private ?float $pf4 = null;

    #[ORM\Column(nullable: true)]   
    private ?float $pf5 = null;


    #[ORM\ManyToOne(inversedBy: 'pfloat')]
    private ?Sprzet $sprzet = null;


    public function __construct()
    {
    }

    protected function getClass() { return self::class; }

   
    public function getPf1(): ?float
    {
        return $this->pf1;
    }

    public function setPf1(?float $pf1): static
    {
        $this->pf1 = $pf1;

        return $this;
    }

    public function getPf2(): ?float
    {
        return $this->pf2;
    }

    public function setPf2(?float $pf2): static
    {
        $this->pf2 = $pf2;

        return $this;
    }

    public function getPf3(): ?float
    {
        return $this->pf3;
    }

    public function setPf3(?float $pf3): static
    {
        $this->pf3 = $pf3;

        return $this;
    }

    public function getPf4(): ?float
    {
        return $this->pf4;
    }

    public function setPf4(?float $pf4): static
    {
        $this->pf4 = $pf4;

        return $this;
    }

    public function getPf5(): ?float
    {
        return $this->pf5;
    }

    public function setPf5(?float $pf5): static
    {
        $this->pf5 = $pf5;

        return $this;
    }
}
