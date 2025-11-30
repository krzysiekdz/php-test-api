<?php

namespace App\Entity\Wyjazdy;

use App\Entity\BaseEntity;
use App\Entity\tAttachment;
use App\Repository\Wyjazdy\WyjazdAttachRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WyjazdAttachRepository::class)]
#[ORM\Table(name: 't_wyjazd_attach')]
class WyjazdAttach extends BaseEntity
{
    use tAttachment;
    use tWyjazdRel;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'attachments')]
    private ?Wyjazd $wyjazd = null;

    public function getWyjazd(): ?Wyjazd
    {
        return $this->wyjazd;
    }

    public function setWyjazd(?Wyjazd $wyjazd): static
    {
        $this->wyjazd = $wyjazd;

        return $this;
    }

    protected function getClass() { return self::class;  }
}
