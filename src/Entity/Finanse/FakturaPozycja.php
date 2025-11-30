<?php

namespace App\Entity\Finanse;

use App\Entity\BaseEntity;
use App\Entity\tMetadata;
use App\Entity\tProduct;
use App\Entity\tUserMeta;
use App\Repository\Finanse\FakturaPozycjaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FakturaPozycjaRepository::class)]
#[ORM\Table(name: "t_faktura_pozycja")]
class FakturaPozycja extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tProduct;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(nullable: true)]
    private ?int $lp = null;

    #[ORM\Column(nullable: true)]
    private ?int $typ = null;  // 1 - produkt, 2 - usługa

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $pkwiu = null;

    #[ORM\ManyToOne(inversedBy: 'pozycje')]
    private ?Faktura $faktura = null;

    protected function getClass() { return self::class;  }


    public function getLp(): ?int
    {
        return $this->lp;
    }

    public function setLp(?int $lp): static
    {
        $this->lp = $lp;

        return $this;
    }

    public function getTyp(): ?int
    {
        return $this->typ;
    }

    public function setTyp(?int $typ): static
    {
        $this->typ = $typ;

        return $this;
    }

    public function getPkwiu(): ?string
    {
        return $this->pkwiu;
    }

    public function setPkwiu(?string $pkwiu): static
    {
        $this->pkwiu = $pkwiu;

        return $this;
    }

    public function getFaktura(): ?Faktura
    {
        return $this->faktura;
    }

    public function setFaktura(?Faktura $faktura): static
    {
        $this->faktura = $faktura;

        return $this;
    }

}
