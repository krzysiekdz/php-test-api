<?php

namespace App\Entity\Strazak;

use App\Entity\BaseEntity;
use App\Repository\Strazak\UbezpieczenieRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: UbezpieczenieRepository::class)]
#[Table(name: 't_ubezpieczenia')]
class Ubezpieczenie extends BaseEntity
{
    use tStrazakDoc;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'ubezpieczenia')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Strazak $strazak = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ubezpieczyciel = null;

    protected function getClass() { return Ubezpieczenie::class; }

    public function getUbezpieczyciel(): ?string
    {
        return $this->ubezpieczyciel;
    }

    public function setUbezpieczyciel(?string $ubezpieczyciel): static
    {
        $this->ubezpieczyciel = $ubezpieczyciel;

        return $this;
    }

}
