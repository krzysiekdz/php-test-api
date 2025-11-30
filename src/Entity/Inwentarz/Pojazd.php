<?php

namespace App\Entity\Inwentarz;

use App\Entity\BaseEntity;
use App\Entity\System\Dict;
use App\Entity\tJednostkaMember;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Inwentarz\PojazdRepository;
use App\Util\ApiNoCreateUpdate;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: PojazdRepository::class)]
#[Table(name: 't_pojazd')]
class Pojazd extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tJednostkaMember;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_rej = null;

    private ?string $nazwa = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $producent = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $marka = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $model = null;

    #[ORM\Column(nullable: true)]
    private ?int $rok_produkcji = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_vin = null;

     #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_karty_pojazdu = null;

    #[ORM\Column(nullable: true)]
    private ?float $stan_licznika = null;

    #[ORM\Column(nullable: true)]
    private ?float $masa_calk = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_operacyjny = null;

    #[ORM\Column(nullable: true)]
    private ?int $liczba_zalogi = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_przeglad = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_ubezpieczenie = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_polisy = null;

    #[ORM\ManyToOne]
    #[JoinColumn(referencedColumnName: 'ident')]
    #[ApiNoCreateUpdate]
    private ?Dict $paliwo = null;

    #[ORM\Column(nullable: true)]
    private ?int $poj_zb_paliwa = null;

    #[ORM\Column(nullable: true)]
    private ?int $poj_zb_wody = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $uwagi = null;

    #[ORM\OneToMany(mappedBy: 'pojazd', targetEntity: PojazdSprzet::class)]
    private Collection $sprzet;

    #[ORM\Column(nullable: true)]
    private ?float $poj_zb_sr_pianotw = null;

    #[ORM\OneToOne(mappedBy: 'pojazd', cascade: ['persist', 'remove'])]
    private ?LokalizacjaSprzetu $lokalizacja = null;

    #[ORM\OneToOne(inversedBy: 'pojazd_rel', cascade: ['persist', 'remove'])]
    private ?Sprzet $sprzet_rel = null;

    public function __construct()
    {
        $this->sprzet = new ArrayCollection();
    }

    protected function getClass() { return self::class; }

    public function asArray(bool $full = false): array {
        $res = $this->shortInfoArray($full);
        $res['sprzet_rel'] = $this->sprzet_rel ? $this->sprzet_rel->shortInfoArray() : null;
        return $res;
    }

    public function shortInfoArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['marka'] = $this->sprzet_rel ? $this->sprzet_rel->getProducent() : $this->marka;
        $res['model'] = $this->sprzet_rel ? $this->sprzet_rel->getModel() : $this->model;
        return $res;
    }

    public function getNrRej(): ?string
    {
        return $this->nr_rej;
    }

    public function setNrRej(?string $nr_rej): static
    {
        $this->nr_rej = $nr_rej;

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

    public function getNrKartyPojazdu(): ?string
    {
        return $this->nr_karty_pojazdu;
    }

    public function setNrKartyPojazdu(?string $nr_karty_pojazdu): static
    {
        $this->nr_karty_pojazdu = $nr_karty_pojazdu;

        return $this;
    }

    public function getStanLicznika(): ?float
    {
        return $this->stan_licznika;
    }

    public function setStanLicznika(?float $stan_licznika): static
    {
        $this->stan_licznika = $stan_licznika;

        return $this;
    }

    public function getMasaCalk(): ?float
    {
        return $this->masa_calk;
    }

    public function setMasaCalk(?float $masa_calk): static
    {
        $this->masa_calk = $masa_calk;

        return $this;
    }

    public function getNrOperacyjny(): ?string
    {
        return $this->nr_operacyjny;
    }

    public function setNrOperacyjny(?string $nr_operacyjny): static
    {
        $this->nr_operacyjny = $nr_operacyjny;

        return $this;
    }

    public function getLiczbaZalogi(): ?int
    {
        return $this->liczba_zalogi;
    }

    public function setLiczbaZalogi(?int $liczba_zalogi): static
    {
        $this->liczba_zalogi = $liczba_zalogi;

        return $this;
    }

 
    public function getProducent(): ?string
    {
        return $this->producent;
    }

    public function setProducent(?string $producent): static
    {
        $this->producent = $producent;

        return $this;
    }

    public function getMarka(): ?string
    {
        return $this->marka;
    }

    public function setMarka(?string $marka): static
    {
        $this->marka = $marka;

        return $this;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(?string $model): static
    {
        $this->model = $model;

        return $this;
    }

    public function getRokProdukcji(): ?int
    {
        return $this->rok_produkcji;
    }

    public function setRokProdukcji(?int $rok_produkcji): static
    {
        $this->rok_produkcji = $rok_produkcji;

        return $this;
    }

    public function getNrVin(): ?string
    {
        return $this->nr_vin;
    }

    public function setNrVin(?string $nr_vin): static
    {
        $this->nr_vin = $nr_vin;

        return $this;
    }

    public function getDataPrzeglad(): ?\DateTimeInterface
    {
        return $this->data_przeglad;
    }

    public function setDataPrzeglad(?\DateTimeInterface $data_przeglad): static
    {
        $this->data_przeglad = $data_przeglad;

        return $this;
    }

    public function getDataUbezpieczenie(): ?\DateTimeInterface
    {
        return $this->data_ubezpieczenie;
    }

    public function setDataUbezpieczenie(?\DateTimeInterface $data_ubezpieczenie): static
    {
        $this->data_ubezpieczenie = $data_ubezpieczenie;

        return $this;
    }

    public function getNrPolisy(): ?string
    {
        return $this->nr_polisy;
    }

    public function setNrPolisy(?string $nr_polisy): static
    {
        $this->nr_polisy = $nr_polisy;

        return $this;
    }

    public function getPaliwo(): ?Dict
    {
        return $this->paliwo;
    }

    public function setPaliwo(?Dict $paliwo): static
    {
        $this->paliwo = $paliwo;

        return $this;
    }

    public function getPojZbPaliwa(): ?int
    {
        return $this->poj_zb_paliwa;
    }

    public function setPojZbPaliwa(?int $poj_zb_paliwa): static
    {
        $this->poj_zb_paliwa = $poj_zb_paliwa;

        return $this;
    }

    public function getPojZbWody(): ?int
    {
        return $this->poj_zb_wody;
    }

    public function setPojZbWody(?int $poj_zb_wody): static
    {
        $this->poj_zb_wody = $poj_zb_wody;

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
     * @return Collection<int, PojazdSprzet>
     */
    public function getSprzet(): Collection
    {
        return $this->sprzet;
    }

    public function addSprzet(PojazdSprzet $sprzet): static
    {
        if (!$this->sprzet->contains($sprzet)) {
            $this->sprzet->add($sprzet);
            $sprzet->setPojazd($this);
        }

        return $this;
    }

    public function removeSprzet(PojazdSprzet $sprzet): static
    {
        if ($this->sprzet->removeElement($sprzet)) {
            // set the owning side to null (unless already changed)
            if ($sprzet->getPojazd() === $this) {
                $sprzet->setPojazd(null);
            }
        }

        return $this;
    }

    public function getPojZbSrPianotw(): ?float
    {
        return $this->poj_zb_sr_pianotw;
    }

    public function setPojZbSrPianotw(?float $poj_zb_sr_pianotw): static
    {
        $this->poj_zb_sr_pianotw = $poj_zb_sr_pianotw;

        return $this;
    }

    public function getLokalizacja(): ?LokalizacjaSprzetu
    {
        return $this->lokalizacja;
    }

    public function setLokalizacja(?LokalizacjaSprzetu $lokalizacja): static
    {
        // unset the owning side of the relation if necessary
        if ($lokalizacja === null && $this->lokalizacja !== null) {
            $this->lokalizacja->setPojazd(null);
        }

        // set the owning side of the relation if necessary
        if ($lokalizacja !== null && $lokalizacja->getPojazd() !== $this) {
            $lokalizacja->setPojazd($this);
        }

        $this->lokalizacja = $lokalizacja;

        return $this;
    }

    public function getSprzetRel(): ?Sprzet
    {
        return $this->sprzet_rel;
    }

    public function setSprzetRel(?Sprzet $sprzet_rel): static
    {
        $this->sprzet_rel = $sprzet_rel;

        return $this;
    }
}
