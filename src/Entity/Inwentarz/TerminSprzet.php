<?php

namespace App\Entity\Inwentarz;

use App\Entity\BaseEntity;
use App\Entity\Strazak\Strazak;
use App\Entity\System\Jednostka;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Inwentarz\TerminSprzetRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: TerminSprzetRepository::class)]
#[Table(name: 't_sprzet_termin')]
class TerminSprzet extends BaseEntity
{
    use tMetadata;
    use tUserMeta;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nazwa = null;

    #[ORM\Column(nullable: true)]
    private ?int $rodzaj = null;

    #[ORM\ManyToOne(inversedBy: 'terminySprzetu')]
    private ?Sprzet $sprzet = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_terminu = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_wykonania = null;

    #[ORM\Column(nullable: true)]
    private ?int $status = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $opis = null;

    #[ORM\ManyToOne]
    private ?Strazak $strazak_opiekun = null;

    protected function getClass() { return TerminSprzet::class; }

     public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['strazak_opiekun'] =  $this->strazak_opiekun ? $this->strazak_opiekun->asArray() : null;
        $res['sprzet'] = $this->sprzet ? $this->sprzet->asArray() : null;
        // $res['data_terminu'] = $this->data_terminu ? $this->data_terminu->format('Y-m-d') : null;
        // $res['data_wykonania'] = $this->data_wykonania ? $this->data_wykonania->format('Y-m-d') : null;
        return $res;
    }

    public function czyNalezyDoJednostki(Jednostka $jednostka): bool {
        if( !$jednostka ) return false;
        /** @var Jednostka */ $j = $this->sprzet->getJednostka();
        if( !$j ) return false; 
        return $j->getId() == $jednostka->getId();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getRodzaj(): ?int
    {
        return $this->rodzaj;
    }

    public function setRodzaj(?int $rodzaj): static
    {
        $this->rodzaj = $rodzaj;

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

    public function getDataTerminu(): ?\DateTimeInterface
    {
        return $this->data_terminu;
    }

    public function setDataTerminu(?\DateTimeInterface $data_terminu): static
    {
        $this->data_terminu = $data_terminu;

        return $this;
    }

    public function getDataWykonania(): ?\DateTimeInterface
    {
        return $this->data_wykonania;
    }

    public function setDataWykonania(?\DateTimeInterface $data_wykonania): static
    {
        $this->data_wykonania = $data_wykonania;

        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(?int $status): static
    {
        $this->status = $status;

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

    public function getStrazakOpiekun(): ?Strazak
    {
        return $this->strazak_opiekun;
    }

    public function setStrazakOpiekun(?Strazak $strazak_opiekun): static
    {
        $this->strazak_opiekun = $strazak_opiekun;

        return $this;
    }
}
