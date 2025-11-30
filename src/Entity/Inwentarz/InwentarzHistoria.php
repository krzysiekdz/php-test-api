<?php

namespace App\Entity\Inwentarz;

use App\Entity\BaseEntity;
use App\Entity\Strazak\Strazak;
use App\Entity\tJednostkaMember;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Inwentarz\InwentarzHistoriaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: InwentarzHistoriaRepository::class)]
#[Table(name: 't_inwentarz_historia')]
class InwentarzHistoria extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tJednostkaMember;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

     /*
        100 - zakup / wprowadzenie
            101 - zakup do magazynu
            102 - zakup do pojazdu
            103 - zakup dla strażaka 
        200 - usunięcie
            201 - usuniecie z magazynu
            202 - usuniecie z samochodu
            203 - usuniecie ze strazaka
        300 - przesunięcie 
            311 - magazyn - magazyn
            312 - magazyn - pojazd
            313 - magazyn - strazak
            321 - pojazd - magazyn
            322 - pojazd - pojazd
            323 - pojazd - strazak
            331 - strazak - magazyn
            332 - strazak - pojazd 
            333 - strazak - strazak
    */

    #[ORM\Column]
    private ?int $type = null;

    #[ORM\ManyToOne]
    private ?Magazyn $magazyn_src = null;

    #[ORM\ManyToOne]
    private ?Magazyn $magazyn_dst = null;

    #[ORM\ManyToOne]
    private ?Pojazd $pojazd_src = null;

    #[ORM\ManyToOne]
    private ?Pojazd $pojazd_dst = null;

    #[ORM\ManyToOne]
    private ?Strazak $strazak_src = null;

    #[ORM\ManyToOne]
    private ?Strazak $strazak_dst = null;

    #[ORM\ManyToOne]
    private ?Sprzet $sprzet = null;

    #[ORM\ManyToOne]
    private ?PojazdLokalizacja $pojazd_lok_src = null;

    #[ORM\ManyToOne]
    private ?PojazdLokalizacja $pojazd_lok_dst = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_op = null;

    #[ORM\Column]
    private ?float $ilosc = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $uwagi = null;

    protected function getClass() { return InwentarzHistoria::class; }

    public function initDefaults() {
        parent::initDefaults();
        $this->data_op = new \DateTime('now');
    }

    public function asArray(bool $full = false): array
    {
        $ret = parent::asArray($full);
        $ret['magazyn_src'] = $this->magazyn_src?->asArray();
        $ret['magazyn_dst'] = $this->magazyn_dst?->asArray();
        $ret['pojazd_src'] = $this->pojazd_src?->shortInfoArray();
        $ret['pojazd_dst'] = $this->pojazd_dst?->shortInfoArray();
        $ret['strazak_src'] = $this->strazak_src?->shortInfoArray();
        $ret['strazak_dst'] = $this->strazak_dst?->shortInfoArray();
        $ret['sprzet'] = $this->sprzet?->shortInfoArray();
        $ret['pojazd_lok_src'] = $this->pojazd_lok_src?->asArray();
        $ret['pojazd_lok_dst'] = $this->pojazd_lok_dst?->asArray();
        return $ret;
    }

    public static function create(array $p): InwentarzHistoria {
        $historia = new InwentarzHistoria();
        $historia->initDefaults();
        $historia->setUserCreated($p['user']);
        $historia->setJednostka($p['jednostka']);

        $historia->setSprzet($p['sprzet']);
        $historia->setType($p['type']);
        $historia->setIlosc($p['ilosc']);
        $historia->setUwagi($p['uwagi']);
        $historia->setDataOp($p['data_op']);

        if($p['magazyn_src'] ?? false)  $historia->setMagazynSrc($p['magazyn_src']);
        if($p['magazyn_dst'] ?? false)  $historia->setMagazynDst($p['magazyn_dst']);
        if($p['strazak_src'] ?? false)  $historia->setStrazakSrc($p['strazak_src']);
        if($p['strazak_dst'] ?? false)  $historia->setStrazakDst($p['strazak_dst']);
        
        return $historia;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(int $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getMagazynSrc(): ?Magazyn
    {
        return $this->magazyn_src;
    }

    public function setMagazynSrc(?Magazyn $magazyn_src): static
    {
        $this->magazyn_src = $magazyn_src;

        return $this;
    }

    public function getMagazynDst(): ?Magazyn
    {
        return $this->magazyn_dst;
    }

    public function setMagazynDst(?Magazyn $magazyn_dst): static
    {
        $this->magazyn_dst = $magazyn_dst;

        return $this;
    }

    public function getPojazdSrc(): ?Pojazd
    {
        return $this->pojazd_src;
    }

    public function setPojazdSrc(?Pojazd $pojazd_src): static
    {
        $this->pojazd_src = $pojazd_src;

        return $this;
    }

    public function getPojazdDst(): ?Pojazd
    {
        return $this->pojazd_dst;
    }

    public function setPojazdDst(?Pojazd $pojazd_dst): static
    {
        $this->pojazd_dst = $pojazd_dst;

        return $this;
    }

    public function getStrazakSrc(): ?Strazak
    {
        return $this->strazak_src;
    }

    public function setStrazakSrc(?Strazak $strazak_src): static
    {
        $this->strazak_src = $strazak_src;

        return $this;
    }

    public function getStrazakDst(): ?Strazak
    {
        return $this->strazak_dst;
    }

    public function setStrazakDst(?Strazak $strazak_dst): static
    {
        $this->strazak_dst = $strazak_dst;

        return $this;
    }

    public function getSprzet(): ?Sprzet
    {
        return $this->sprzet;
    }

    public function setSprzet(?Sprzet $sprzet): static
    {
        $this->sprzet = $sprzet;

        return $this;
    }

    public function getPojazdLokSrc(): ?PojazdLokalizacja
    {
        return $this->pojazd_lok_src;
    }

    public function setPojazdLokSrc(?PojazdLokalizacja $pojazd_lok_src): static
    {
        $this->pojazd_lok_src = $pojazd_lok_src;

        return $this;
    }

    public function getPojazdLokDst(): ?PojazdLokalizacja
    {
        return $this->pojazd_lok_dst;
    }

    public function setPojazdLokDst(?PojazdLokalizacja $pojazd_lok_dst): static
    {
        $this->pojazd_lok_dst = $pojazd_lok_dst;

        return $this;
    }

    public function getDataOp(): ?\DateTimeInterface
    {
        return $this->data_op;
    }

    public function setDataOp(?\DateTimeInterface $data_op): static
    {
        $this->data_op = $data_op;

        return $this;
    }

    public function getIlosc(): ?float
    {
        return $this->ilosc;
    }

    public function setIlosc(float $ilosc): static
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
}
