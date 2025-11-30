<?php

namespace App\Entity\Zawody;

use App\Entity\BaseEntity;
use App\Entity\Strazak\Strazak;
use App\Entity\tAddress;
use App\Entity\tDateTime;
use App\Entity\tStd;
use App\Entity\tType;
use App\Repository\Zawody\ZawodyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ZawodyRepository::class)]
#[ORM\Table(name: 't_zawody')]
class Zawody extends BaseEntity
{
    use tStd;
    use tAddress;
    use tType; //typ zawodów
    use tDateTime;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $zdobyte_miejsce = null;  

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $uwagi = null;

    #[ORM\OneToMany(mappedBy: 'zawody', targetEntity: ZawodyStrazak::class)]
    private Collection $strazacy;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nazwa = null;

    public function __construct()
    {
        $this->strazacy = new ArrayCollection();
    }

    protected function getClass() { return self::class;  }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['type'] = $this->type?->getIdent();
        return $res;
    }

    public function getZdobyteMiejsce(): ?string
    {
        return $this->zdobyte_miejsce;
    }

    public function setZdobyteMiejsce(?string $zdobyte_miejsce): static
    {
        $this->zdobyte_miejsce = $zdobyte_miejsce;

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
     * @return Collection<int, ZawodyStrazak>
     */
    public function getStrazacy(): Collection
    {
        return $this->strazacy;
    }

    public function addStrazacy(ZawodyStrazak $strazacy): static
    {
        if (!$this->strazacy->contains($strazacy)) {
            $this->strazacy->add($strazacy);
            $strazacy->setZawody($this);
        }

        return $this;
    }

    public function removeStrazacy(ZawodyStrazak $strazacy): static
    {
        if ($this->strazacy->removeElement($strazacy)) {
            // set the owning side to null (unless already changed)
            if ($strazacy->getZawody() === $this) {
                $strazacy->setZawody(null);
            }
        }

        return $this;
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

   
}
