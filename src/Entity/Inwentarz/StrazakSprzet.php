<?php

namespace App\Entity\Inwentarz;

use App\Entity\BaseEntity;
use App\Entity\Strazak\Strazak;
use App\Entity\System\Jednostka;
use App\Entity\tMetadata;
use App\Entity\tStrazakRel;
use App\Entity\tUserMeta;
use App\Repository\Inwentarz\StrazakSprzetRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;
use Doctrine\DBAL\Types\Types;

#[ORM\Entity(repositoryClass: StrazakSprzetRepository::class)]
#[Table(name: 't_strazak_sprzet')]
class StrazakSprzet extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tSprzetRel;
    use tStrazakRel;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'sprzet')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Strazak $strazak = null;

    #[ORM\ManyToOne(inversedBy: 'strazacy')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Sprzet $sprzet = null;

    #[ORM\ManyToOne]
    private ?Magazyn $magazyn = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_wydania = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_zwrotu = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $uwagi_wydanie = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $uwagi_zwrot = null;

    #[ORM\Column]
    private ?float $ilosc_wydana = null;

    #[ORM\Column]
    private ?float $ilosc_zwrot = null;

    //-------------- pola nie zwiazane z baza danych 

    protected ?MagazynSprzet $magazyn_sprzet = null;

    protected function getClass() { return StrazakSprzet::class; }

    public static function create(array $p): StrazakSprzet {
        $item = new StrazakSprzet();
        $item->initDefaults();
        $item->setUserCreated($p['user']);
        $item->setStrazak($p['strazak']);
        $item->setSprzet($p['sprzet']);
        $item->setMagazyn($p['magazyn']);
        $item->setIlosc($p['ilosc']);
        $item->setUwagi($p['uwagi']);
        $item->setWartoscB($p['wartosc_b']);
        return $item;
    }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res = array_merge( $res, $this->arraySprzetRel() );
        $res['strazak_id'] =  $this->strazak?->getId() ;
        $res['strazak'] =  $this->strazak?->getNazwisko() . ' ' . $this->strazak?->getImie();
        $res['strazak_numer_legitymacji'] =  $this->strazak?->getNumerLegitymacji();
        $res['magazyn_ilosc'] = $this->magazyn_sprzet?->getIlosc() ?? 0;
        return $res;
    }

    public function getJednostka(): ?Jednostka {
        return $this->strazak?->getJednostka();
    }

    public function getMagazynSprzet(): ?MagazynSprzet
    {
        return $this->magazyn_sprzet;
    }

    public function setMagazynSprzet(?MagazynSprzet $magazyn_sprzet): static
    {
        $this->magazyn_sprzet = $magazyn_sprzet;

        return $this;
    }

     public function getDataZwrotu(): ?\DateTimeInterface
    {
        return $this->data_zwrotu;
    }

    public function setDataZwrotu(?\DateTimeInterface $data_zwrotu): static
    {
        $this->data_zwrotu = $data_zwrotu;

        return $this;
    }

    public function getDataWydania(): ?\DateTimeInterface
    {
        return $this->data_wydania;
    }

    public function setDataWydania(?\DateTimeInterface $data_wydania): static
    {
        $this->data_wydania = $data_wydania;

        return $this;
    }

    public function getUwagiWydanie(): ?string
    {
        return $this->uwagi_wydanie;
    }

    public function getUwagiZwrot(): ?string
    {
        return $this->uwagi_zwrot;
    }

    public function setUwagiWydanie(?string $uwagi_wydanie): static
    {
        $this->uwagi_wydanie = $uwagi_wydanie;

        return $this;
    }

    public function setUwagiZwrot(?string $uwagi_zwrot): static
    {
        $this->uwagi_zwrot = $uwagi_zwrot;

        return $this;
    }

    public function getIloscWydana(): ?float
    {
        return $this->ilosc_wydana;
    }

    public function getIloscZwrot(): ?float
    {
        return $this->ilosc_zwrot;
    }

    public function setIloscWydana(?float $ilosc_wydana): static
    {
        $this->ilosc_wydana = $ilosc_wydana;

        return $this;
    }

    public function setIloscZwrot(?float $ilosc_zwrot): static
    {
        $this->ilosc_zwrot = $ilosc_zwrot;

        return $this;
    }

}
