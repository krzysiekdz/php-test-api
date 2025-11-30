<?php

namespace App\Entity\System;

use App\Entity\BaseEntity;
use App\Entity\tStd;
use App\Repository\System\GrupaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GrupaRepository::class)]
#[ORM\Table(name: "t_grupa")]
class Grupa extends BaseEntity
{
    use tStd;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nazwa = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;  //nazwa tableki, do jakiej grupa się odnosi

    protected function getClass() { return self::class;  }

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }
}
