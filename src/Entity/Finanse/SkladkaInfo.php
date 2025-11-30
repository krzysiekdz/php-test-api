<?php

namespace App\Entity\Finanse;

use App\Repository\Finanse\SkladkaInfoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\BaseEntity;
use App\Entity\tStd;
use App\Entity\tDate;

#[ORM\Entity(repositoryClass: SkladkaInfoRepository::class)]
#[ORM\Table(name: "t_skladka_info")]
class SkladkaInfo extends BaseEntity
{
    use tStd;
    use tDate;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nazwa = null;

    /*
    1 - składka członkowska
    2 - składka okolicznościowa
    3 - wpisowe 
    4 - darowizna
    */
    #[ORM\Column(nullable: true)]
    private ?int $type = null;

    #[ORM\Column(nullable: true)]
    private ?float $kwota = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $uwagi = null;

    #[ORM\OneToMany(mappedBy: 'skladka_info', targetEntity: Skladka::class)]
    private Collection $wplaty;

    public function __construct()
    {
        $this->wplaty = new ArrayCollection();
    }

    protected function getClass() { return self::class;  }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        return $res;
    }

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(?string $nazwa): static
    {
        $this->nazwa = $nazwa;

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

    public function getKwota(): ?float
    {
        return $this->kwota;
    }

    public function setKwota(?float $kwota): static
    {
        $this->kwota = $kwota;

        return $this;
    }

    public function getUwagi(): ?string
    {
        return $this->uwagi;
    }

    public function setUwagi(?string $uwagi): static
    {
        $this->uwagi = $uwagi;

        return $this;
    }

    /**
     * @return Collection<int, Skladka>
     */
    public function getWplaty(): Collection
    {
        return $this->wplaty;
    }

    public function addWplaty(Skladka $wplaty): static
    {
        if (!$this->wplaty->contains($wplaty)) {
            $this->wplaty->add($wplaty);
            $wplaty->setSkladkaInfo($this);
        }

        return $this;
    }

    public function removeWplaty(Skladka $wplaty): static
    {
        if ($this->wplaty->removeElement($wplaty)) {
            // set the owning side to null (unless already changed)
            if ($wplaty->getSkladkaInfo() === $this) {
                $wplaty->setSkladkaInfo(null);
            }
        }

        return $this;
    }
}
