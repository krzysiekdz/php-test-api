<?php

namespace App\Entity\Inwentarz;

use App\Entity\BaseEntity;
use App\Entity\System\Jednostka;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Inwentarz\PojazdSprzetRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: PojazdSprzetRepository::class)]
#[Table(name: 't_pojazd_sprzet')]
class PojazdSprzet extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tSprzetRel;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'sprzet')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Pojazd $pojazd = null;

    #[ORM\ManyToOne(inversedBy: 'pojazdy')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Sprzet $sprzet = null;

    #[ORM\ManyToOne]
    private ?Magazyn $magazyn = null;

    #[ORM\ManyToOne]
    private ?PojazdLokalizacja $pojazd_lok = null;

    protected function getClass() { return PojazdSprzet::class; }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res = array_merge( $res, $this->arraySprzetRel() );
        $res['pojazd_id'] =  $this->pojazd?->getId() ;
        $res['pojazd'] =  $this->pojazd?->getProducent() . ' ' . $this->pojazd?->getNrRej();
        $res['skrytka_id'] =  $this->pojazd_lok?->getId();
        $res['skrytka'] =  $this->pojazd_lok?->getNazwa() ?? '';
        return $res;
    }

    public function getJednostka(): ?Jednostka {
        return $this->pojazd?->getJednostka();
    }

    public function getPojazd(): ?Pojazd
    {
        return $this->pojazd;
    }

    public function setPojazd(?Pojazd $pojazd): static
    {
        $this->pojazd = $pojazd;

        return $this;
    }

    public function getPojazdLok(): ?PojazdLokalizacja
    {
        return $this->pojazd_lok;
    }

    public function setPojazdLok(?PojazdLokalizacja $pojazd_lok): static
    {
        $this->pojazd_lok = $pojazd_lok;

        return $this;
    }

    
}
