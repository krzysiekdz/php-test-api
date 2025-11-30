<?php

namespace App\Entity\WydrukKonfig;

use App\Entity\BaseEntity;
use App\Entity\System\Jednostka;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\WydrukKonfig\SzkolenieSkierowanieKonfigSectionRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: SzkolenieSkierowanieKonfigSectionRepository::class)]
#[Table(name: "t_szkolenie_skierowanie_konfig_section")]
class SzkolenieSkierowanieKonfigSection extends BaseEntity
{
    use tWydrukKonfigSection;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'sections')]
    private ?SzkolenieSkierowanieKonfig $konfig = null;

    protected function getClass() { return self::class;  }

    public function getKonfig(): ?SzkolenieSkierowanieKonfig
    {
        return $this->konfig;
    }

    public function setKonfig(?SzkolenieSkierowanieKonfig $konfig): static
    {
        $this->konfig = $konfig;

        return $this;
    }
    
}
