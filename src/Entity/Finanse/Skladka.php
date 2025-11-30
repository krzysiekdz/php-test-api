<?php

namespace App\Entity\Finanse;

use App\Entity\BaseEntity;
use App\Entity\Strazak\Strazak;
use App\Entity\System\Dict;
use App\Entity\tStd;
use App\Entity\tStrazakRel;
use App\Entity\tType;
use App\Repository\Finanse\SkladkaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SkladkaRepository::class)]
#[ORM\Table(name: "t_skladka")]
class Skladka extends BaseEntity
{
    use tStd;
    use tType;  //typ skladki
    use tStrazakRel;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;
   
    #[ORM\ManyToOne]
    private ?Strazak $strazak = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_wplaty = null;

    #[ORM\Column(nullable: true)]
    private ?float $kwota = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nazwa = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $uwagi = null;

    #[ORM\ManyToOne(inversedBy: 'wplaty')]
    private ?SkladkaInfo $skladka_info = null;

    #[ORM\ManyToOne]
    private ?Strazak $odbiorca = null;

    /*
    1 - nieopłacona 
    2 - częściowo opłacona
    3 - opłacona w terminie 
    4 - opłacona po terminie
    */
    #[ORM\Column(nullable: true)]
    private ?int $status = null;

    protected function getClass() { return self::class;  }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['strazak'] = $this->strazak?->shortInfoArray();
        $res['odbiorca'] = $this->odbiorca?->shortInfoArray();
        $res['skladka_info'] = $this->skladka_info?->asArray();
        $res['type'] = $this->type?->getIdent();
        return $res;
    }

    public function getDataWplaty(): ?\DateTimeInterface
    {
        return $this->data_wplaty;
    }

    public function setDataWplaty(?\DateTimeInterface $data_wplaty): static
    {
        $this->data_wplaty = $data_wplaty;

        return $this;
    }

    public function getKwota(): ?float
    {
        return $this->kwota;
    }

    public function setKwota(?float $kwota): static
    {
        $this->kwota = $kwota;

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

    public function getUwagi(): ?string
    {
        return $this->uwagi;
    }

    public function setUwagi(?string $uwagi): static
    {
        $this->uwagi = $uwagi;

        return $this;
    }

    public function getSkladkaInfo(): ?SkladkaInfo
    {
        return $this->skladka_info;
    }

    public function setSkladkaInfo(?SkladkaInfo $skladka_info): static
    {
        $this->skladka_info = $skladka_info;

        return $this;
    }

    public function getOdbiorca(): ?Strazak
    {
        return $this->odbiorca;
    }

    public function setOdbiorca(?Strazak $odbiorca): static
    {
        $this->odbiorca = $odbiorca;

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
}
