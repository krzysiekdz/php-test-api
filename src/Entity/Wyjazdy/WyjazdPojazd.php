<?php

namespace App\Entity\Wyjazdy;

use App\Entity\BaseEntity;
use App\Entity\Inwentarz\Pojazd;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Wyjazdy\WyjazdPojazdRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping\OrderBy;

#[ORM\Entity(repositoryClass: WyjazdPojazdRepository::class)]
#[ORM\Table(name: "t_wyjazd_pojazd")]
class WyjazdPojazd extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    // use tWyjazd;
    use tWyjazdRel;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne]
    private ?Pojazd $pojazd = null;

    #[ORM\ManyToOne(inversedBy: 'pojazdy')]
    private ?Wyjazd $wyjazd = null;

    //order by WyjazdStrazak#funkcja ASC
    #[ORM\OneToMany(mappedBy: 'wyjazd_pojazd', targetEntity: WyjazdStrazak::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['funkcja' => 'ASC'])]
    private Collection $strazacy;

    #[ORM\Column(nullable: true)]
    private ?float $licznik_start = null;

    #[ORM\Column(nullable: true)]
    private ?float $licznik_end = null;

    #[ORM\Column(nullable: true)]
    private ?int $czas_postoju = null;

    #[ORM\Column(nullable: true)]
    private ?int $czas_autopompy = null;

    #[ORM\Column(nullable: true)]
    private ?int $czas_wyciagarki = null;

    #[ORM\Column(nullable: true)]
    private ?int $czas_ogrzewania = null;

    #[ORM\Column(nullable: true)]
    private ?int $czas_oswietlenia = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $uwagi = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date_tm_zadysponowanie = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date_tm_wyjazd = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date_tm_na_miejscu = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date_tm_zakonczenie_dzialan = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date_tm_powrot_baza = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date_tm_zawrocenie = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date_tm_przedysponowanie = null;

    #[ORM\Column(nullable: true)]
    private ?bool $czy_anulowany = null; //czy dyspozycja anulowana

    public function __construct()
    {
        $this->strazacy = new ArrayCollection();
    }

    protected function getClass() { return self::class;  }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        // $res['pojazd_id'] =  $this->pojazd?->getId() ;
        $res['pojazd'] =  $this->pojazd?->asArray($full);
        $res['pojazd_strazacy'] = array_map(fn($s) => $s->asArray($full), $this->strazacy->toArray());
        $res['wyjazd'] = $this->wyjazd?->shortInfoArray() ?? [];
        return $res;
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

    public function getWyjazd(): ?Wyjazd
    {
        return $this->wyjazd;
    }

    public function setWyjazd(?Wyjazd $wyjazd): static
    {
        $this->wyjazd = $wyjazd;

        return $this;
    }

    public function getLicznikStart(): ?float
    {
        return $this->licznik_start;
    }

    public function setLicznikStart(?float $licznik_start): static
    {
        $this->licznik_start = $licznik_start;

        return $this;
    }

    public function getLicznikEnd(): ?float
    {
        return $this->licznik_end;
    }

    public function setLicznikEnd(?float $licznik_end): static
    {
        $this->licznik_end = $licznik_end;

        return $this;
    }

    public function getCzasPostoju(): ?int
    {
        return $this->czas_postoju;
    }

    public function setCzasPostoju(?int $czas_postoju): static
    {
        $this->czas_postoju = $czas_postoju;

        return $this;
    }

    public function getCzasAutopompy(): ?int
    {
        return $this->czas_autopompy;
    }

    public function setCzasAutopompy(?int $czas_autopompy): static
    {
        $this->czas_autopompy = $czas_autopompy;

        return $this;
    }

    public function getCzasOgrzewania(): ?int
    {
        return $this->czas_ogrzewania;
    }

    public function setCzasOgrzewania(?int $czas_ogrzewania): static
    {
        $this->czas_ogrzewania = $czas_ogrzewania;

        return $this;
    }

    public function getCzasOswietlenia(): ?int
    {
        return $this->czas_oswietlenia;
    }

    public function setCzasOswietlenia(?int $czas_oswietlenia): static
    {
        $this->czas_oswietlenia = $czas_oswietlenia;

        return $this;
    }

    public function getCzasWyciagarki(): ?int
    {
        return $this->czas_wyciagarki;
    }

    public function setCzasWyciagarki(?int $czas_wyciagarki): static
    {
        $this->czas_wyciagarki = $czas_wyciagarki;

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

    public function getDateTmZadysponowanie(): ?\DateTimeInterface
    {
        return $this->date_tm_zadysponowanie;
    }

    public function setDateTmZadysponowanie(?\DateTimeInterface $date_tm_zadysponowanie): static
    {
        $this->date_tm_zadysponowanie = $date_tm_zadysponowanie;

        return $this;
    }

    public function getDateTmWyjazd(): ?\DateTimeInterface
    {
        return $this->date_tm_wyjazd;
    }

    public function setDateTmWyjazd(?\DateTimeInterface $date_tm_wyjazd): static
    {
        $this->date_tm_wyjazd = $date_tm_wyjazd;

        return $this;
    }

    public function getDateTmNaMiejscu(): ?\DateTimeInterface
    {
        return $this->date_tm_na_miejscu;
    }

    public function setDateTmNaMiejscu(?\DateTimeInterface $date_tm_na_miejscu): static
    {
        $this->date_tm_na_miejscu = $date_tm_na_miejscu;

        return $this;
    }

    public function getDateTmZakonczenieDzialan(): ?\DateTimeInterface
    {
        return $this->date_tm_zakonczenie_dzialan;
    }

    public function setDateTmZakonczenieDzialan(?\DateTimeInterface $date_tm_zakonczenie_dzialan): static
    {
        $this->date_tm_zakonczenie_dzialan = $date_tm_zakonczenie_dzialan;

        return $this;
    }

    public function getDateTmPowrotBaza(): ?\DateTimeInterface
    {
        return $this->date_tm_powrot_baza;
    }

    public function setDateTmPowrotBaza(?\DateTimeInterface $date_tm_powrot_baza): static
    {
        $this->date_tm_powrot_baza = $date_tm_powrot_baza;

        return $this;
    }

    public function getDateTmZawrocenie(): ?\DateTimeInterface
    {
        return $this->date_tm_zawrocenie;
    }

    public function setDateTmZawrocenie(?\DateTimeInterface $date_tm_zawrocenie): static
    {
        $this->date_tm_zawrocenie = $date_tm_zawrocenie;

        return $this;
    }

    public function getDateTmPrzedysponowanie(): ?\DateTimeInterface
    {
        return $this->date_tm_przedysponowanie;
    }

    public function setDateTmPrzedysponowanie(?\DateTimeInterface $date_tm_przedysponowanie): static
    {
        $this->date_tm_przedysponowanie = $date_tm_przedysponowanie;

        return $this;
    }

    public function getCzyAnulowany(): ?bool
    {
        return $this->czy_anulowany;
    }

    public function setCzyAnulowany(?bool $czy_anulowany): static
    {
        $this->czy_anulowany = $czy_anulowany;
        return $this;
    }

    public function getCzasWyjazdu(): string {
        $d = $this->date_tm_wyjazd->diff($this->date_tm_powrot_baza);
        // $czas_wyjazdu = $d->h > 0 ? $d->h . 'godz.' . $d->i . 'min' : $d->i . 'min';
        // czas wyjazdu: dni, godziny, minuty
        $czas_wyjazdu = ($d->d > 0 ? $d->d . 'd ' : '') .
                        ($d->h > 0 ? $d->h . 'g ' : '') .
                        ($d->i > 0 ? $d->i . 'm' : '');
        if ($czas_wyjazdu === '') {
            $czas_wyjazdu = '0m';
        }
        return $czas_wyjazdu;
    }

     /**
     * @return Collection<int, WyjazdStrazak>
     */
    public function getStrazacy(): Collection
    {
        return $this->strazacy;
    }

    public function addStrazacy(WyjazdStrazak $strazak): static
    {
        if (!$this->strazacy->contains($strazak)) {
            $this->strazacy->add($strazak);
            $strazak->setWyjazdPojazd($this);
        }

        return $this;
    }

    public function removeStrazacy(WyjazdStrazak $strazak): static
    {
        if ($this->strazacy->removeElement($strazak)) {
            // set the owning side to null (unless already changed)
            if ($strazak->getWyjazdPojazd() === $this) {
                $strazak->setWyjazdPojazd(null);
                $strazak->setWyjazd(null);
            }
        }

        return $this;
    }

    public function findWyjazdStrazak(int $id): ?WyjazdStrazak {
        foreach($this->strazacy as $s) {
            if($s->getId() === $id) return $s;
        }
        return null;
    }

}
