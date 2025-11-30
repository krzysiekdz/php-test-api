<?php

namespace App\Entity\Strazak;

use App\Entity\BaseEntity;
use App\Entity\tDate;
use App\Entity\tStd;
use App\Repository\Strazak\ZarzadRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ZarzadRepository::class)]
#[ORM\Table(name: 't_zarzad')]
class Zarzad extends BaseEntity
{
    use tStd;
    use tDate;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne]
    private ?Strazak $prezes = null;

    #[ORM\ManyToOne]
    private ?Strazak $wiceprezes = null;

    #[ORM\ManyToOne]
    private ?Strazak $naczelnik = null;

    #[ORM\ManyToOne]
    private ?Strazak $zastepca_naczelnika = null;

    #[ORM\ManyToOne]
    private ?Strazak $sekretarz = null;

    #[ORM\ManyToOne]
    private ?Strazak $gospodarz = null;

    #[ORM\ManyToOne]
    private ?Strazak $kronikarz = null;

    #[ORM\ManyToOne]
    private ?Strazak $czlonek1 = null;

    #[ORM\ManyToOne]
    private ?Strazak $czlonek2 = null;

    #[ORM\ManyToOne]
    private ?Strazak $czlonek3 = null;

    #[ORM\ManyToOne]
    private ?Strazak $przewodniczacy_kr = null;

    #[ORM\ManyToOne]
    private ?Strazak $wiceprzewodniczacy_kr = null;

    #[ORM\ManyToOne]
    private ?Strazak $sekretarz_kr = null;

    #[ORM\ManyToOne]
    private ?Strazak $czlonek1_kr = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $uwagi = null;

    #[ORM\Column(nullable: true)]
    private ?bool $czy_aktualny = null;

    protected function getClass() { return self::class;  }

    public function getPrezes(): ?Strazak
    {
        return $this->prezes;
    }

    public function setPrezes(?Strazak $prezes): static
    {
        $this->prezes = $prezes;

        return $this;
    }

    public function getWiceprezes(): ?Strazak
    {
        return $this->wiceprezes;
    }

    public function setWiceprezes(?Strazak $wiceprezes): static
    {
        $this->wiceprezes = $wiceprezes;

        return $this;
    }

    public function getNaczelnik(): ?Strazak
    {
        return $this->naczelnik;
    }

    public function setNaczelnik(?Strazak $naczelnik): static
    {
        $this->naczelnik = $naczelnik;

        return $this;
    }

    public function getZastepcaNaczelnika(): ?Strazak
    {
        return $this->zastepca_naczelnika;
    }

    public function setZastepcaNaczelnika(?Strazak $zastepca_naczelnika): static
    {
        $this->zastepca_naczelnika = $zastepca_naczelnika;

        return $this;
    }

    public function getSekretarz(): ?Strazak
    {
        return $this->sekretarz;
    }

    public function setSekretarz(?Strazak $sekretarz): static
    {
        $this->sekretarz = $sekretarz;

        return $this;
    }

    public function getGospodarz(): ?Strazak
    {
        return $this->gospodarz;
    }

    public function setGospodarz(?Strazak $gospodarz): static
    {
        $this->gospodarz = $gospodarz;

        return $this;
    }

    public function getKronikarz(): ?Strazak
    {
        return $this->kronikarz;
    }

    public function setKronikarz(?Strazak $kronikarz): static
    {
        $this->kronikarz = $kronikarz;

        return $this;
    }

    public function getCzlonek1(): ?Strazak
    {
        return $this->czlonek1;
    }

    public function setCzlonek1(?Strazak $czlonek1): static
    {
        $this->czlonek1 = $czlonek1;

        return $this;
    }

    public function getCzlonek2(): ?Strazak
    {
        return $this->czlonek2;
    }

    public function setCzlonek2(?Strazak $czlonek2): static
    {
        $this->czlonek2 = $czlonek2;

        return $this;
    }

    public function getCzlonek3(): ?Strazak
    {
        return $this->czlonek3;
    }

    public function setCzlonek3(?Strazak $czlonek3): static
    {
        $this->czlonek3 = $czlonek3;

        return $this;
    }

    public function getPrzewodniczacyKr(): ?Strazak
    {
        return $this->przewodniczacy_kr;
    }

    public function setPrzewodniczacyKr(?Strazak $przewodniczacy_kr): static
    {
        $this->przewodniczacy_kr = $przewodniczacy_kr;

        return $this;
    }

    public function getWiceprzewodniczacyKr(): ?Strazak
    {
        return $this->wiceprzewodniczacy_kr;
    }

    public function setWiceprzewodniczacyKr(?Strazak $wiceprzewodniczacy_kr): static
    {
        $this->wiceprzewodniczacy_kr = $wiceprzewodniczacy_kr;

        return $this;
    }

    public function getSekretarzKr(): ?Strazak
    {
        return $this->sekretarz_kr;
    }

    public function setSekretarzKr(?Strazak $sekretarz_kr): static
    {
        $this->sekretarz_kr = $sekretarz_kr;

        return $this;
    }

    public function getCzlonek1Kr(): ?Strazak
    {
        return $this->czlonek1_kr;
    }

    public function setCzlonek1Kr(?Strazak $czlonek1_kr): static
    {
        $this->czlonek1_kr = $czlonek1_kr;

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

    public function isCzyAktualny(): ?bool
    {
        return $this->czy_aktualny;
    }

    public function setCzyAktualny(?bool $czy_aktualny): static
    {
        $this->czy_aktualny = $czy_aktualny;

        return $this;
    }
}
