<?php

namespace App\Entity\Wyjazdy;

use App\Entity\BaseEntity;
use App\Entity\Strazak\Strazak;
use App\Entity\System\Podmiot;
use App\Entity\tAddress;
use App\Entity\tDateTime;
use App\Entity\tStd;
use App\Entity\tType;
use App\Repository\Wyjazdy\WyjazdRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;
use Doctrine\DBAL\Types\Types;

#[ORM\Entity(repositoryClass: WyjazdRepository::class)]
#[Table(name: "t_wyjazd")]
class Wyjazd extends BaseEntity
{
    use tStd;
    use tAddress;
    use tWyjazd;
    use tType;  //rodzaj wyjazdu

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_wyjazdu = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_meldunku = null;

    /*
        1 - teren gminy
        2 - teren powiatu
        3 - poza powiatem
    */
    #[ORM\Column(nullable: true)]
    private ?int $lokalizacja = null;

    /*
        NULL lub 0 - akcja ratownicza
        1 - wyjazd gospodarczy
    */

    #[ORM\Column(nullable: true)]
    private ?int $mode = 0;

    #[ORM\Column(nullable: true)]
    private ?float $stawka_godz = null;

    #[ORM\Column(length: 256, nullable: true)]
    private ?string $nazwa = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $uwagi = null;

    // deprecated
    #[ORM\ManyToOne]
    private ?Strazak $dyspozytor = null;

    #[ORM\ManyToOne]
    private ?Podmiot $podmiot_dyspozytor = null;

    #[ORM\ManyToOne]
    private ?Strazak $dowodca = null;

    //aby przy dodawaniu wyjazdu mozna dodać pojazdy, należy dodać "cascade: ['persist']" 
    #[ORM\OneToMany(mappedBy: 'wyjazd', targetEntity: WyjazdPojazd::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $pojazdy;

    #[ORM\OneToMany(mappedBy: 'wyjazd', targetEntity: WyjazdSprzet::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $sprzet;

    #[ORM\OneToMany(mappedBy: 'wyjazd', targetEntity: WyjazdStrazak::class)]
    private Collection $strazacy;

    #[ORM\OneToMany(mappedBy: 'wyjazd', targetEntity: WyjazdAttach::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $attachments;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nazwisko = null;

    #[ORM\Column(nullable: true)]
    private ?float $odleglosc = null;

     #[ORM\Column(length: 255, nullable: true)]
    private ?string $miejsce_dzialania = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date_tm_alarm = null;


    public function __construct()
    {
        $this->pojazdy = new ArrayCollection();
        $this->sprzet = new ArrayCollection();
        $this->strazacy = new ArrayCollection();
        $this->attachments = new ArrayCollection();
    }

    protected function getClass() { return self::class;  }

    public function asArray(bool $full = false): array {
        $res = $this->shortInfoArray($full);
        $res['wyjazd_pojazdy'] = array_map(fn($p) => $p->asArray(), $this->pojazdy->toArray());
        return $res;
    }

    public function shortInfoArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['type'] = $this->type?->getIdent() ?? '';
        $res['type_name'] = $this->type?->getNazwa() ?? '';
        $res['podmiot_dyspozytor'] = $this->podmiot_dyspozytor?->asArray($full) ?? (object)[];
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

    public function getMode(): ?int
    {
        return $this->mode;
    }

    public function setMode(?int $mode): static
    {
        $this->mode = $mode;

        return $this;
    }

    public function getNrWyjazdu(): ?string
    {
        return $this->nr_wyjazdu;
    }

    public function setNrWyjazdu(?string $nr_wyjazdu): static
    {
        $this->nr_wyjazdu = $nr_wyjazdu;

        return $this;
    }

    public function getNrMeldunku(): ?string
    {
        return $this->nr_meldunku;
    }

    public function setNrMeldunku(?string $nr_meldunku): static
    {
        $this->nr_meldunku = $nr_meldunku;

        return $this;
    }

     public function getDateTmAlarm(): ?\DateTimeInterface
    {
        return $this->date_tm_alarm;
    }

    public function setDateTmAlarm(?\DateTimeInterface $date_tm_alarm): static
    {
        $this->date_tm_alarm = $date_tm_alarm;

        return $this;
    }

    public function getMiejsceDzialania(): ?string
    {
        return $this->miejsce_dzialania;
    }

    public function setMiejsceDzialania(?string $miejsce_dzialania): static
    {
        $this->miejsce_dzialania = $miejsce_dzialania;

        return $this;
    }

    public function getLokalizacja(): ?int
    {
        return $this->lokalizacja;
    }

    public function setLokalizacja(?int $lokalizacja): static
    {
        $this->lokalizacja = $lokalizacja;

        return $this;
    }

    public function getOdleglosc(): ?float
    {
        return $this->odleglosc;
    }

    public function setOdleglosc(?float $odleglosc): static
    {
        $this->odleglosc = $odleglosc;

        return $this;
    }

    public function getStawkaGodz(): ?float
    {
        return $this->stawka_godz;
    }

    public function setStawkaGodz(?float $stawka_godz): static
    {
        $this->stawka_godz = $stawka_godz;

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

    public function getPodmiotDyspozytor(): ?Podmiot
    {
        return $this->podmiot_dyspozytor;
    }

    public function setPodmiotDyspozytor(?Podmiot $podmiot_dyspozytor): static
    {
        $this->podmiot_dyspozytor = $podmiot_dyspozytor;

        return $this;
    }

    public function getDowodca(): ?Strazak
    {
        return $this->dowodca;
    }

    public function setDowodca(?Strazak $dowodca): static
    {
        $this->dowodca = $dowodca;

        return $this;
    }

    /**
     * @return Collection<int, WyjazdPojazd>
     */
    public function getPojazdy(): Collection
    {
        return $this->pojazdy;
    }

    public function addPojazdy(WyjazdPojazd $pojazdy): static
    {
        if (!$this->pojazdy->contains($pojazdy)) {
            $this->pojazdy->add($pojazdy);
            $pojazdy->setWyjazd($this);
        }

        return $this;
    }

    public function removePojazdy(WyjazdPojazd $pojazdy): static
    {
        if ($this->pojazdy->removeElement($pojazdy)) {
            // set the owning side to null (unless already changed)
            if ($pojazdy->getWyjazd() === $this) {
                $pojazdy->setWyjazd(null);
            }
        }

        return $this;
    }

    public function findWyjazdPojazd(int $id): ?WyjazdPojazd {
        foreach($this->pojazdy as $p) {
            if($p->getId() === $id) return $p;
        }
        return null;
    }

    /**
     * @return Collection<int, WyjazdSprzet>
     */
    public function getSprzet(): Collection
    {
        return $this->sprzet;
    }

    public function addSprzet(WyjazdSprzet $sprzet): static
    {
        if (!$this->sprzet->contains($sprzet)) {
            $this->sprzet->add($sprzet);
            $sprzet->setWyjazd($this);
        }

        return $this;
    }

    public function removeSprzet(WyjazdSprzet $sprzet): static
    {
        if ($this->sprzet->removeElement($sprzet)) {
            // set the owning side to null (unless already changed)
            if ($sprzet->getWyjazd() === $this) {
                $sprzet->setWyjazd(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, WyjazdStrazak>
     */
    public function getStrazacy(): Collection
    {
        return $this->strazacy;
    }

    public function addStrazacy(WyjazdStrazak $strazacy): static
    {
        if (!$this->strazacy->contains($strazacy)) {
            $this->strazacy->add($strazacy);
            $strazacy->setWyjazd($this);
        }

        return $this;
    }

    public function removeStrazacy(WyjazdStrazak $strazacy): static
    {
        if ($this->strazacy->removeElement($strazacy)) {
            // set the owning side to null (unless already changed)
            if ($strazacy->getWyjazd() === $this) {
                $strazacy->setWyjazd(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, WyjazdAttach>
     */
    public function getAttachments(): Collection
    {
        return $this->attachments;
    }

    public function addAttachment(WyjazdAttach $attachment): static
    {
        if (!$this->attachments->contains($attachment)) {
            $this->attachments->add($attachment);
            $attachment->setWyjazd($this);
        }

        return $this;
    }

    public function removeAttachment(WyjazdAttach $attachment): static
    {
        if ($this->attachments->removeElement($attachment)) {
            // set the owning side to null (unless already changed)
            if ($attachment->getWyjazd() === $this) {
                $attachment->setWyjazd(null);
            }
        }

        return $this;
    }

    public function getNazwisko(): ?string
    {
        return $this->nazwisko;
    }

    public function setNazwisko(?string $nazwisko): static
    {
        $this->nazwisko = $nazwisko;

        return $this;
    }
}
