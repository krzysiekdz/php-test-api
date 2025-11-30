<?php

namespace App\Entity\Inwentarz;

use App\Entity\BaseEntity;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Inwentarz\SprzetWLokalizacjiRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: SprzetWLokalizacjiRepository::class)]
#[Table(name: 't_sprzet_w_lokalizacji')]
class SprzetWLokalizacji extends BaseEntity
{
    use tMetadata;
    use tUserMeta;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?LokalizacjaSprzetu $lokalizacja = null;

    #[ORM\ManyToOne(inversedBy: 'lokalizacje')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Sprzet $sprzet = null;
   
   
    public function __construct()
    {
    }

    protected function getClass() { return SprzetWLokalizacji::class; }

   

    public function getLokalizacja(): ?LokalizacjaSprzetu
    {
        return $this->lokalizacja;
    }

    public function setLokalizacja(?LokalizacjaSprzetu $lokalizacja): static
    {
        $this->lokalizacja = $lokalizacja;

        return $this;
    }

    public function getSprzet(): ?Sprzet
    {
        return $this->sprzet;
    }

    public function setSprzet(?Sprzet $sprzet): static
    {
        $this->sprzet = $sprzet;

        return $this;
    }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);

        $res['id'] = $this->lokalizacja->getId();
        $res['__id__'] = $this->getId();
        $res['idparent'] = $this->lokalizacja->getIdparent()?->getId();
        $res['id_pojazd'] = $this->lokalizacja->getPojazd()?->getId();
        $res['id_sprzet'] = $this->lokalizacja->getSprzet()?->getId();
        $res['nazwa'] = $this->lokalizacja->getNazwa();
        $res['typ'] = $this->lokalizacja->getTypLokalizacji();

        return $res;
    }
}