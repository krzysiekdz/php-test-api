<?php

namespace App\Entity\Wyjazdy;

use App\Entity\BaseEntity;
use App\Entity\Inwentarz\Sprzet;
use App\Entity\Strazak\Strazak;
use App\Entity\System\Jednostka;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Wyjazdy\WyjazdSprzetRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WyjazdSprzetRepository::class)]
#[ORM\Table(name: "t_wyjazd_sprzet")]
class WyjazdSprzet extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tWyjazdRel;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne]
    private ?Sprzet $sprzet = null;

    #[ORM\ManyToOne]
    private ?Strazak $strazak = null;

    #[ORM\ManyToOne(inversedBy: 'sprzet')]
    private ?Wyjazd $wyjazd = null;

    #[ORM\Column(nullable: true)]
    private ?int $czas_pracy = null;

    #[ORM\Column(nullable: true)]
    private ?float $ilosc = null;//ilosc zuzyta - opcjonalnie

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $uwagi = null;

    #[ORM\Column(nullable: true)]
    private ?bool $czy_zuzyto = null;

    protected function getClass() { return self::class;  }


    public function getSprzet(): ?Sprzet
    {
        return $this->sprzet;
    }

    public function setSprzet(?Sprzet $sprzet): static
    {
        $this->sprzet = $sprzet;

        return $this;
    }

    public function getWyjazd(): ?Wyjazd
    {
        return $this->wyjazd;
    }

    public function setWyjazd(?Wyjazd $wyjazd): static
    {
        $this->wyjazd = $wyjazd;

        return $this;
    }

    public function getCzasPracy(): ?int
    {
        return $this->czas_pracy;
    }

    public function setCzasPracy(?int $czas_pracy): static
    {
        $this->czas_pracy = $czas_pracy;

        return $this;
    }

    public function getIlosc(): ?float
    {
        return $this->ilosc;
    }

    public function setIlosc(?float $ilosc): static
    {
        $this->ilosc = $ilosc;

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

    public function getCzyZuzyto(): ?bool
    {
        return $this->czy_zuzyto;
    }

    public function setCzyZuzyto(?bool $czy_zuzyto): static
    {
        $this->czy_zuzyto = $czy_zuzyto;

        return $this;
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
    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['sprzet_id'] =  $this->sprzet?->getId() ;
        $res['strazak'] = $this->strazak?->shortInfoArray() ?? [];
        $res['strazak_id'] =  $this->strazak?->getId() ;
        // $res['strazak'] =  $this->strazak?->getImieNazwisko() ;
        return $res;
    }
}
