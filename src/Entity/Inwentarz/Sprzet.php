<?php

namespace App\Entity\Inwentarz;

use App\Entity\BaseEntity;
use App\Entity\Finanse\Faktura;
use App\Entity\Finanse\FakturaPozycja;
use App\Entity\Inwentarz\Params\tSprzetWithParams;
use App\Entity\System\Dict;
use App\Entity\System\Grupa;
use App\Entity\tImgUrl;
use App\Entity\tJednostkaMember;
use App\Entity\tMetadata;
use App\Entity\tProduct;
use App\Entity\tUserMeta;
use App\Repository\Inwentarz\SprzetRepository;
use App\Util\ApiNoCreateUpdate;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;
use Doctrine\ORM\Mapping\Table;

use function App\Util\asArray;

#[ORM\Entity(repositoryClass: SprzetRepository::class)]
#[Table(name: 't_sprzet')]
class Sprzet extends BaseEntity
{

    use tMetadata;
    use tUserMeta;
    use tJednostkaMember;
    use tProduct;
    use tImgUrl;
    use tSprzetWithParams;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_inwent = null;

    //@deprecated - stosowac pole "producent"
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $marka = null;

    /*
        1 - środek trwały
        2 - środek nietrwały
        //3 - środek materiałowy//srodki materialowe raczej jako osobna tabelka?
        //4 - wyposażenie osobiste//tego nie ma
    */
    public static $types = [1, 2];

    #[ORM\Column(nullable: true)]
    private ?int $typ_srodka = null;

    /*
        1 - OSP
        2 - Gmina
    */
    public static $wlasciciele = [1, 2];

    #[ORM\Column(nullable: true)]
    private ?int $wlasciciel = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_wpr = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_wykr = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $uwagi_wykr = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_produkcji = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $uwagi = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_przydatnosci = null;

    //@deprecated - stosowac pole "model"
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $typ = null;

    //@deprecated
    #[ORM\ManyToOne]
    #[JoinColumn(referencedColumnName: 'ident')]
    #[ApiNoCreateUpdate]
    private ?Dict $kategoria = null;

    #[ORM\OneToMany(mappedBy: 'sprzet', targetEntity: MagazynSprzet::class, orphanRemoval: true, cascade: ['remove'],)]
    private Collection $magazyny;

    #[ORM\OneToMany(mappedBy: 'sprzet', targetEntity: PojazdSprzet::class,  orphanRemoval: true, cascade: ['remove'],)]
    private Collection $pojazdy;

    #[ORM\OneToMany(mappedBy: 'sprzet', targetEntity: StrazakSprzet::class, orphanRemoval: true, cascade: ['remove'],)]
    private Collection $strazacy;

    #[ORM\ManyToOne]
    private ?Faktura $faktura = null;

    #[ORM\ManyToOne]
    private ?FakturaPozycja $faktura_pozycja = null;

    //?po co grupa?
    #[ORM\ManyToOne]
    private ?Grupa $grupa = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $kat_1 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $kat_2 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $kat_3 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $kat_4 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $kat_1_id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $kat_2_id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_seryjny = null;

    //@deprecated
    #[ORM\Column(type: Types::TEXT, nullable: true)]
     private ?string $numery_seryjne = null;

     #[ORM\Column(length: 255, nullable: true)]
     private ?string $producent = null;

     #[ORM\Column(length: 255, nullable: true)]
     private ?string $model = null;

     #[ORM\Column(length: 255, nullable: true)]
     private ?string $opis_dodatkowy = null;

     #[ORM\Column(length: 255, nullable: true)]
     private ?string $kolor = null;

     #[ORM\Column(length: 255, nullable: true)]
     private ?string $material = null;

     #[ORM\Column(nullable: true)]
     private ?float $srednica = null;

     #[ORM\Column(nullable: true)]
     private ?float $dlugosc = null;

     #[ORM\Column(nullable: true)]
     private ?float $waga = null;

    #[ORM\OneToMany(mappedBy: 'sprzet', targetEntity: SprzetAttach::class, orphanRemoval: true, cascade: ['remove'])]
    private Collection $attachments;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $barcode = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $custom_barcode = null;

     #[ORM\OneToOne(mappedBy: 'sprzet', cascade: ['persist', 'remove'])]
     private ?LokalizacjaSprzetu $sprzet_jako_lokalizacja = null;

     #[ORM\OneToMany(mappedBy: 'sprzet', targetEntity: SprzetWLokalizacji::class, orphanRemoval: true, cascade: ['remove'])]
     private Collection $lokalizacje;

    // sprawny, uszkodzony, w naprawie, wycofany
    #[ORM\Column(nullable: true, options: ["default" => 0])]
    private ?int $stan_techniczny = 0;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_certyfikatu = null;


    //-------------------

    public function __construct()
    {
        $this->magazyny = new ArrayCollection();
        $this->strazacy = new ArrayCollection();
        $this->pojazdy = new ArrayCollection();
        $this->attachments = new ArrayCollection();
        $this->initParams();
        $this->lokalizacje = new ArrayCollection();
        $this->terminySprzetu = new ArrayCollection();
    }

     //----------- pola pomocniczne, nie związane z bazą danych w tej tabelce
    
     public function setMagazyn(?MagazynSprzet $v) { $this->magazyn = $v; }
     public function getMagazyn() { return $this->magazyn; }
     private ?MagazynSprzet $magazyn = null;
     
     public function setPojazd(?PojazdSprzet $v) { $this->pojazd = $v; }
     public function getPojazd() { return $this->pojazd; }
     private ?PojazdSprzet $pojazd = null;
 
     public function setStrazak(?StrazakSprzet $v) { $this->strazak = $v; }
     public function getStrazak() { return $this->strazak; }
     private ?StrazakSprzet $strazak = null;

     #[ORM\Column(type: Types::TEXT, nullable: true)]
     private ?string $opis = null;

     #[ORM\OneToMany(mappedBy: 'sprzet', targetEntity: TerminSprzet::class)]
     private Collection $terminySprzetu;

     #[ORM\OneToOne(mappedBy: 'sprzet_rel', cascade: ['persist', 'remove'])]
     private ?Pojazd $pojazd_rel = null;

     

    protected function getClass() { return Sprzet::class; }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['jednostka_id'] =  $this->jednostka->getId() ;
        // $res['kategoria'] = $this->getKategoria()?->getIdent();
        $res['magazyn'] = $this->magazyn?->asArray(); 
        // $res['pojazd'] = $this->pojazd?->asArray();
        $res['strazak'] = $this->strazak?->asArray();
        $res['pojazd'] = $this->pojazd_rel?->shortInfoArray($full);
        // $res['magazyny_rel'] = asArray($this->magazyny);
        $res['magazyny_rel'] = [];
        // $res['pojazdy_rel'] = asArray($this->pojazdy);
        $res['pojazdy_rel'] = [];
        // $res['strazacy_rel'] = asArray($this->strazacy);
        $res['strazacy_rel'] = asArray(array_filter(asArray($this->strazacy), fn($s) => $s['data_zwrotu'] == null));
        $res['ilosc_rel'] = count( $res['magazyny_rel'] ) + count( $res['pojazdy_rel'] ) + count( $res['strazacy_rel'] );
        $res['lokalizacje'] = asArray($this->lokalizacje);
        $res['jm'] = $this->jm?->getIdent();
        $res['jm_nazwa'] = $this->jm?->getNazwa();

        $res['nr_dok'] = $this->faktura?->getNumer() ?? '';
        $res['data_zakupu'] = $this->faktura?->getDataSprzedazy()->format('Y-m-d') ?? '';
        $sprzedawca = $this->faktura?->getSprzedawca();
        $res['sprzedawca'] = $sprzedawca?->getNazwa() ?? '';
        $this->paramsAsArray($res);
        return $res;
    }

    public function shortInfoArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['jm'] = $this->jm?->getIdent();
        $res['jm_nazwa'] = $this->jm?->getNazwa();
        return $res;
    }

     /**
     * @return Collection<int, SprzetAttach>
     */
    public function getAttachments(): Collection
    {
        return $this->attachments;
    }

    public function getAttachmentOfType($type = 1): ?SprzetAttach
    {
        foreach($this->attachments as $a) {
            if($a->getType() == $type) return $a;
        }
        return null;
    }

    public function addAttachment(SprzetAttach $attachment): static
    {
        if (!$this->attachments->contains($attachment)) {
            $this->attachments->add($attachment);
            $attachment->setSprzet($this);
        }

        return $this;
    }

    public function removeAttachment(SprzetAttach $attachment): static
    {
        if ($this->attachments->removeElement($attachment)) {
            // set the owning side to null (unless already changed)
            if ($attachment->getSprzet() === $this) {
                $attachment->setSprzet(null);
            }
        }

        return $this;
    }


    public function getNrInwent(): ?string
    {
        return $this->nr_inwent;
    }

    public function setNrInwent(?string $nr_inwent): static
    {
        $this->nr_inwent = $nr_inwent;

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

    public function getTypSrodka(): ?int
    {
        return $this->typ_srodka;
    }

    public function setTypSrodka(?int $typ_srodka): static
    {
        if( !in_array($typ_srodka, self::$types)) {
            $typ_srodka = self::$types[0];
        }
        $this->typ_srodka = $typ_srodka;

        return $this;
    }

    public function getWlasciciel(): ?int
    {
        return $this->wlasciciel;
    }

    public function setWlasciciel(?int $wlasciciel): static
    {
        if( !in_array($wlasciciel, self::$wlasciciele)) {
            $wlasciciel = self::$wlasciciele[0];
        }
        $this->wlasciciel = $wlasciciel;

        return $this;
    }

    public function getDataWpr(): ?\DateTimeInterface
    {
        return $this->data_wpr;
    }

    public function setDataWpr(?\DateTimeInterface $data_wpr): static
    {
        $this->data_wpr = $data_wpr;

        return $this;
    }

    public function getDataWykr(): ?\DateTimeInterface
    {
        return $this->data_wykr;
    }

    public function setDataWykr(?\DateTimeInterface $data_wykr): static
    {
        $this->data_wykr = $data_wykr;

        return $this;
    }

    public function getUwagiWykr(): ?string
    {
        return $this->uwagi_wykr;
    }

    public function setUwagiWykr(?string $uwagi_wykr): static
    {
        $this->uwagi_wykr = $uwagi_wykr;

        return $this;
    }

    public function getDataProdukcji(): ?\DateTimeInterface
    {
        return $this->data_produkcji;
    }

    public function setDataProdukcji(?\DateTimeInterface $data_produkcji): static
    {
        $this->data_produkcji = $data_produkcji;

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

    public function getDataPrzydatnosci(): ?\DateTimeInterface
    {
        return $this->data_przydatnosci;
    }

    public function setDataPrzydatnosci(?\DateTimeInterface $data_przydatnosci): static
    {
        $this->data_przydatnosci = $data_przydatnosci;

        return $this;
    }

    public function getTyp(): ?string
    {
        return $this->typ;
    }

    public function setTyp(?string $typ): static
    {
        $this->typ = $typ;

        return $this;
    }

    public function getKategoria(): ?Dict
    {
        return $this->kategoria;
    }

    public function setKategoria(?Dict $kategoria): static
    {
        $this->kategoria = $kategoria;

        return $this;
    }

    

    /**
     * @return Collection<int, MagazynSprzet>
     */
    public function getMagazyny(): Collection
    {
        return $this->magazyny;
    }

    public function addMagazyny(MagazynSprzet $magazyny): static
    {
        if (!$this->magazyny->contains($magazyny)) {
            $this->magazyny->add($magazyny);
            $magazyny->setSprzet($this);
        }

        return $this;
    }

    public function removeMagazyny(MagazynSprzet $magazyny): static
    {
        if ($this->magazyny->removeElement($magazyny)) {
            // set the owning side to null (unless already changed)
            if ($magazyny->getSprzet() === $this) {
                $magazyny->setSprzet(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, StrazakSprzet>
     */
    public function getStrazacy(): Collection
    {
        return $this->strazacy;
    }

    public function addStrazacy(StrazakSprzet $strazacy): static
    {
        if (!$this->strazacy->contains($strazacy)) {
            $this->strazacy->add($strazacy);
            $strazacy->setSprzet($this);
        }

        return $this;
    }

    public function removeStrazacy(StrazakSprzet $strazacy): static
    {
        if ($this->strazacy->removeElement($strazacy)) {
            // set the owning side to null (unless already changed)
            if ($strazacy->getSprzet() === $this) {
                $strazacy->setSprzet(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, PojazdSprzet>
     */
    public function getPojazdy(): Collection
    {
        return $this->pojazdy;
    }

    public function addPojazdy(PojazdSprzet $pojazdy): static
    {
        if (!$this->pojazdy->contains($pojazdy)) {
            $this->pojazdy->add($pojazdy);
            $pojazdy->setSprzet($this);
        }

        return $this;
    }

    public function removePojazdy(PojazdSprzet $pojazdy): static
    {
        if ($this->pojazdy->removeElement($pojazdy)) {
            // set the owning side to null (unless already changed)
            if ($pojazdy->getSprzet() === $this) {
                $pojazdy->setSprzet(null);
            }
        }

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

    public function getFakturaPozycja(): ?FakturaPozycja
    {
        return $this->faktura_pozycja;
    }

    public function setFakturaPozycja(?FakturaPozycja $faktura_pozycja): static
    {
        $this->faktura_pozycja = $faktura_pozycja;

        return $this;
    }

    public function getGrupa(): ?Grupa
    {
        return $this->grupa;
    }

    public function setGrupa(?Grupa $grupa): static
    {
        $this->grupa = $grupa;

        return $this;
    }

    public function getKat1(): ?string
    {
        return $this->kat_1;
    }

    public function setKat1(?string $kat_1): static
    {
        $this->kat_1 = $kat_1;

        return $this;
    }

    public function getKat2(): ?string
    {
        return $this->kat_2;
    }

    public function setKat2(?string $kat_2): static
    {
        $this->kat_2 = $kat_2;

        return $this;
    }

    public function getKat3(): ?string
    {
        return $this->kat_3;
    }

    public function setKat3(?string $kat_3): static
    {
        $this->kat_3 = $kat_3;

        return $this;
    }

    public function getKat4(): ?string
    {
        return $this->kat_4;
    }

    public function setKat4(?string $kat_4): static
    {
        $this->kat_4 = $kat_4;

        return $this;
    }

    public function getKat1Id(): ?string
    {
        return $this->kat_1_id;
    }

    public function setKat1Id(?string $kat_1_id): static
    {
        $this->kat_1_id = $kat_1_id;

        return $this;
    }

    public function getKat2Id(): ?string
    {
        return $this->kat_2_id;
    }

    public function setKat2Id(?string $kat_2_id): static
    {
        $this->kat_2_id = $kat_2_id;

        return $this;
    }

    public function getNrSeryjny(): ?string
    {
        return $this->nr_seryjny;
    }

    public function setNrSeryjny(?string $nr_seryjny): static
    {
        $this->nr_seryjny = $nr_seryjny;

        return $this;
    }

    public function getNumerySeryjne(): ?string
    {
        return $this->numery_seryjne;
    }

    public function setNumerySeryjne(?string $numery_seryjne): static
    {
        $this->numery_seryjne = $numery_seryjne;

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

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(?string $model): static
    {
        $this->model = $model;

        return $this;
    }

    public function getOpisDodatkowy(): ?string
    {
        return $this->opis_dodatkowy;
    }

    public function setOpisDodatkowy(?string $opis_dodatkowy): static
    {
        $this->opis_dodatkowy = $opis_dodatkowy;

        return $this;
    }

    public function getKolor(): ?string
    {
        return $this->kolor;
    }

    public function setKolor(?string $kolor): static
    {
        $this->kolor = $kolor;

        return $this;
    }

    public function getMaterial(): ?string
    {
        return $this->material;
    }

    public function setMaterial(?string $material): static
    {
        $this->material = $material;

        return $this;
    }

    public function getSrednica(): ?float
    {
        return $this->srednica;
    }

    public function setSrednica(?float $srednica): static
    {
        $this->srednica = $srednica;

        return $this;
    }

    public function getDlugosc(): ?float
    {
        return $this->dlugosc;
    }

    public function setDlugosc(?float $dlugosc): static
    {
        $this->dlugosc = $dlugosc;

        return $this;
    }

    public function getWaga(): ?float
    {
        return $this->waga;
    }

    public function setWaga(?float $waga): static
    {
        $this->waga = $waga;

        return $this;
    }

    public function getBarcode(): ?string
    {
        return $this->barcode;
    }

    public function setBarcode(?string $barcode): static
    {
        $this->barcode = $barcode;

        return $this;
    }

    public function getCustomBarcode(): ?string
    {
        return $this->custom_barcode;
    }

    public function setCustomBarcode(?string $custom_barcode): static
    {
        $this->custom_barcode = $custom_barcode;

        return $this;
    }

    public function getSprzetJakoLokalizacja(): ?LokalizacjaSprzetu
    {
        return $this->sprzet_jako_lokalizacja;
    }

    public function setSprzetJakoLokalizacja(?LokalizacjaSprzetu $sprzet_jako_lokalizacja): static
    {
        // unset the owning side of the relation if necessary
        if ($sprzet_jako_lokalizacja === null && $this->sprzet_jako_lokalizacja !== null) {
            $this->sprzet_jako_lokalizacja->setSprzet(null);
        }

        // set the owning side of the relation if necessary
        if ($sprzet_jako_lokalizacja !== null && $sprzet_jako_lokalizacja->getSprzet() !== $this) {
            $sprzet_jako_lokalizacja->setSprzet($this);
        }

        $this->sprzet_jako_lokalizacja = $sprzet_jako_lokalizacja;

        return $this;
    }

    /**
     * @return Collection<int, SprzetWLokalizacji>
     */
    public function getLokalizacje(): Collection
    {
        return $this->lokalizacje;
    }

    public function addLokalizacje(SprzetWLokalizacji $lokalizacje): static
    {
        if (!$this->lokalizacje->contains($lokalizacje)) {
            $this->lokalizacje->add($lokalizacje);
            $lokalizacje->setSprzet($this);
        }

        return $this;
    }

    public function removeLokalizacje(SprzetWLokalizacji $lokalizacje): static
    {
        if ($this->lokalizacje->removeElement($lokalizacje)) {
            // set the owning side to null (unless already changed)
            if ($lokalizacje->getSprzet() === $this) {
                $lokalizacje->setSprzet(null);
            }
        }

        return $this;
    }

    public function getOpis(): ?string
    {
        return $this->opis;
    }

    public function setOpis(?string $opis): static
    {
        $this->opis = $opis;

        return $this;
    }

    /**
     * @return Collection<int, TerminSprzet>
     */
    public function getTerminySprzetu(): Collection
    {
        return $this->terminySprzetu;
    }

    public function addTerminySprzetu(TerminSprzet $terminySprzetu): static
    {
        if (!$this->terminySprzetu->contains($terminySprzetu)) {
            $this->terminySprzetu->add($terminySprzetu);
            $terminySprzetu->setSprzet($this);
        }

        return $this;
    }

    public function removeTerminySprzetu(TerminSprzet $terminySprzetu): static
    {
        if ($this->terminySprzetu->removeElement($terminySprzetu)) {
            // set the owning side to null (unless already changed)
            if ($terminySprzetu->getSprzet() === $this) {
                $terminySprzetu->setSprzet(null);
            }
        }

        return $this;
    }

    public function getPojazdRel(): ?Pojazd
    {
        return $this->pojazd_rel;
    }

    public function setPojazdRel(?Pojazd $pojazd_rel): static
    {
        // unset the owning side of the relation if necessary
        if ($pojazd_rel === null && $this->pojazd_rel !== null) {
            $this->pojazd_rel->setSprzetRel(null);
        }

        // set the owning side of the relation if necessary
        if ($pojazd_rel !== null && $pojazd_rel->getSprzetRel() !== $this) {
            $pojazd_rel->setSprzetRel($this);
        }

        $this->pojazd_rel = $pojazd_rel;

        return $this;
    }

    public function getStanTechniczny(): ?int
    {
        return $this->stan_techniczny;
    }

    public function setStanTechniczny(?int $stan_techniczny): static
    {
        $this->stan_techniczny = $stan_techniczny;

        return $this;
    }

    public function getNrCertyfikatu(): ?string
    {
        return $this->nr_certyfikatu;
    }

    public function setNrCertyfikatu(?string $nr_certyfikatu): static
    {
        $this->nr_certyfikatu = $nr_certyfikatu;

        return $this;
    }

   

}
