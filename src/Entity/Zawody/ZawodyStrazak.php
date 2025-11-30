<?php

namespace App\Entity\Zawody;

use App\Entity\BaseEntity;
use App\Entity\Strazak\Strazak;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Zawody\ZawodyStrazakRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ZawodyStrazakRepository::class)]
#[ORM\Table(name: 't_zawody_strazak')]
class ZawodyStrazak extends BaseEntity
{
    use tMetadata;
    use tUserMeta;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne]
    private ?Strazak $strazak = null;

    #[ORM\ManyToOne(inversedBy: 'strazacy')]
    private ?Zawody $zawody = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $uwagi = null;

    protected function getClass() { return self::class;  }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['strazak'] = $this->strazak?->shortInfoArray() ?? [];
        $res['zawody_id'] = $this->zawody?->getId() ?? null;
        return $res;
    }

    public function getStrazak(): ?Strazak
    {
        return $this->strazak;
    }

    public function setStrazak(?Strazak $strazak): static
    {
        $this->strazak = $strazak;

        return $this;
    }

    public function getZawody(): ?Zawody
    {
        return $this->zawody;
    }

    public function setZawody(?Zawody $zawody): static
    {
        $this->zawody = $zawody;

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
}
