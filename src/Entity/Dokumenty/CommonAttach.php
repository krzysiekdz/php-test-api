<?php

namespace App\Entity\Dokumenty;

use App\Entity\BaseEntity;
use App\Entity\System\Grupa;
use App\Entity\tAttachment;
use App\Entity\tJednostkaMember;
use App\Repository\Dokumenty\CommonAttachRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CommonAttachRepository::class)]
#[ORM\Table(name: 't_common_attach')]
class CommonAttach extends BaseEntity
{
    use tAttachment;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne]
    private ?Grupa $grupa = null;

    protected function getClass() { return self::class;  }


    public function getGrupa(): ?Grupa
    {
        return $this->grupa;
    }

    public function setGrupa(?Grupa $grupa): static
    {
        $this->grupa = $grupa;

        return $this;
    }
}
