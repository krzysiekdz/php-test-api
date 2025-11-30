<?php

namespace App\Entity\System;

use App\Entity\BaseEntity;
use App\Entity\tAddress;
use App\Entity\tJednostkaMember;
use App\Entity\tStd;
use App\Repository\System\PodmiotRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PodmiotRepository::class)]
#[ORM\Table(name: "t_podmiot")]
class Podmiot extends BaseEntity
{
    use tStd;
    use tAddress;
    use tJednostkaMember;

    protected function getClass() { return self::class;  }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nazwa = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $spec1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $spec2 = null;

    /*
       1 - lekarz - badania 
       2 - organizator - szkolenia
       3 - dyspozytor - wyjazdy
     */
    #[ORM\Column(nullable: true)]
    private ?int $type = null;

    #[ORM\Column(nullable: true)]
    private ?bool $is_default = null;

    #[ORM\Column(nullable: true)]
    private ?bool $is_hidden = null;

    // public function asArray(bool $full = true): array {
    //     $full = true;
    //     $res = parent::asArray($full);
    //     return $res;
    // }

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(?string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getSpec1(): ?string
    {
        return $this->spec1;
    }

    public function setSpec1(?string $spec1): static
    {
        $this->spec1 = $spec1;

        return $this;
    }

    public function getSpec2(): ?string
    {
        return $this->spec2;
    }

    public function setSpec2(?string $spec2): static
    {
        $this->spec2 = $spec2;

        return $this;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(?int $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getIsDefault(): ?bool
    {
        return $this->is_default;
    }

    public function setIsDefault(?bool $is_default): static
    {
        $this->is_default = $is_default;

        return $this;
    }

    public function getIsHidden(): ?bool
    {
        return $this->is_hidden;
    }

    public function setIsHidden(?bool $is_hidden): static
    {
        $this->is_hidden = $is_hidden;

        return $this;
    }
}
