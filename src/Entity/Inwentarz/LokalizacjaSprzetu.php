<?php

namespace App\Entity\Inwentarz;

use App\Entity\BaseEntity;
use App\Entity\tJednostkaMember;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Inwentarz\LokalizacjaSprzetuRepository;
use App\Util\ApiShow;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: LokalizacjaSprzetuRepository::class)]
#[Table(name: 't_lokalizacja_sprzetu')]
class LokalizacjaSprzetu extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tJednostkaMember;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255)]
    protected ?string $nazwa = null;

    #[ORM\ManyToOne(targetEntity: LokalizacjaSprzetu::class, inversedBy: "children")]
    #[ORM\JoinColumn(name: "idparent", referencedColumnName: "id", nullable: true)]
    private ?LokalizacjaSprzetu $idparent = null;

    #[ORM\OneToMany(mappedBy: "idparent", targetEntity: LokalizacjaSprzetu::class, cascade: ['persist', 'remove'])]
    private Collection $children;

    // 0 - remiza, 1 - pomieszczenie, 2 - szafa, 3 półka/szuflada , 4 - wieszak, 5 - inna
    // 100 - pojazd, 101 - skrytka 
    // 200 - sprzet jako lokalizacja
    // 300 - lokalizacja zewnętrzna
    #[ORM\Column(nullable: true)]
    private ?int $typ_lokalizacji = null;

    #[ORM\OneToOne(inversedBy: 'lokalizacja', cascade: ['persist'])]
    private ?Pojazd $pojazd = null;

    #[ORM\OneToOne(inversedBy: 'sprzet_jako_lokalizacja', cascade: ['persist'])]
    private ?Sprzet $sprzet = null;

    public function __construct()
    {
        $this->children = new ArrayCollection();
    }

    protected function getClass() { return LokalizacjaSprzetu::class; }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['idparent'] = $this->getIdparent()?->getId() ?? 0;

        return $res;
    }

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getIdparent(): ?LokalizacjaSprzetu
    {
        return $this->idparent;
    }

    public function setIdparent(?LokalizacjaSprzetu $idparent): static
    {
        $this->idparent = $idparent;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getChildren(): Collection
    {
        return $this->children;
    }

    public function addChildren(self $children): static
    {
        if (!$this->children->contains($children)) {
            $this->children->add($children);
            $children->setIdparent($this);
        }

        return $this;
    }

    public function removeChildren(self $children): static
    {
        if ($this->children->removeElement($children)) {
            // set the owning side to null (unless already changed)
            if ($children->getIdparent() === $this) {
                $children->setIdparent(null);
            }
        }

        return $this;
    }

    public function getTypLokalizacji(): ?int
    {
        return $this->typ_lokalizacji;
    }

    public function setTypLokalizacji(int $type): static
    {
        $this->typ_lokalizacji = $type;

        return $this;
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

    public function getSprzet(): ?Sprzet
    {
        return $this->sprzet;
    }

    public function setSprzet(?Sprzet $sprzet): static
    {
        $this->sprzet = $sprzet;

        return $this;
    }
}