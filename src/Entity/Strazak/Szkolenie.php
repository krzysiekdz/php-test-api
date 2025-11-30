<?php

namespace App\Entity\Strazak;

use App\Entity\BaseEntity;
use App\Entity\System\Podmiot;
use App\Repository\Strazak\SzkolenieRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: SzkolenieRepository::class)]
#[Table(name: 't_szkolenia')]
class Szkolenie extends BaseEntity
{
    use tStrazakDoc;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;
   
    #[ORM\ManyToOne(inversedBy: 'szkolenia')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Strazak $strazak = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $organizator = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $organizator_title = null;

    #[ORM\ManyToOne]
    private ?Podmiot $podmiot_organizator = null;

    public function asArray(bool $full = true): array {
        $res = $this->asArray2($full);
        $res['podmiot_organizator'] = $this->podmiot_organizator?->asArray($full) ?? (object)[];
        return $res;
    }

    protected function getClass() { return Szkolenie::class; }

    public function getOrganizator(): ?string
    {
        return $this->organizator;
    }

    public function setOrganizator(?string $organizator): static
    {
        $this->organizator = $organizator;

        return $this;
    }

    public function getOrganizatorTitle(): ?string
    {
        return $this->organizator_title;
    }

    public function setOrganizatorTitle(?string $organizator_title): static
    {
        $this->organizator_title = $organizator_title;

        return $this;
    }

    public function getPodmiotOrganizator(): ?Podmiot
    {
        return $this->podmiot_organizator;
    }

    public function setPodmiotOrganizator(?Podmiot $podmiot_organizator): static
    {
        $this->podmiot_organizator = $podmiot_organizator;

        return $this;
    }
}
