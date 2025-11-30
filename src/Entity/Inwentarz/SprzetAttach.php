<?php

namespace App\Entity\Inwentarz;

use App\Entity\BaseEntity;
use App\Entity\tAttachment;
use App\Repository\Inwentarz\SprzetAttachRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: SprzetAttachRepository::class)]
#[Table(name: 't_sprzet_attach')]
class SprzetAttach extends BaseEntity
{
    use tAttachment;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

   
    #[ORM\ManyToOne(inversedBy: 'attachments')]
    #[ORM\JoinColumn(nullable: false)]
    protected ?Sprzet $sprzet = null;

    protected function getClass() { return SprzetAttach::class; }

    public function getSprzet(): ?Sprzet
    {
        return $this->sprzet;
    }

    public function setSprzet(?Sprzet $sprzet): static
    {
        $this->sprzet = $sprzet;

        return $this;
    }

    /*
        type = 1 - główne zdjecie sprzetu
        type = 2 - pozostale zdjecia sprzetu (galeria)
        type = 3 - inne zalaczniki (wszystko oprocz zdjec)
    */
    
}
