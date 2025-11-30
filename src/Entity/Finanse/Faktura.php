<?php

namespace App\Entity\Finanse;

use App\Entity\BaseEntity;
use App\Entity\tSimpleDoc;
use App\Entity\tStd;
use App\Repository\Finanse\FakturaRepository;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity(repositoryClass: FakturaRepository::class)]
#[ORM\Table(name: "t_faktura")]
class Faktura extends BaseEntity
{
    use tStd;
    use tSimpleDoc;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_sprzedazy = null;

    #[ORM\Column(nullable: true)]
    private ?int $type = null;

    #[ORM\Column(nullable: true)]
    private ?int $status = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_oplacenia = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_termin = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?FakturaSprzedawca $sprzedawca = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?FakturaNabywca $nabywca = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $osoba_wyst = null;

    #[ORM\ManyToOne]
    private ?Kontrahent $sprzedawca_ident = null;

    #[ORM\ManyToOne]
    private ?Kontrahent $nabywca_ident = null;

    #[ORM\OneToMany(mappedBy: 'faktura', targetEntity: FakturaPozycja::class)]
    private Collection $pozycje;

    public function __construct()
    {
        $this->pozycje = new ArrayCollection();
    }

    protected function getClass() { return self::class;  }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['sprzedawca'] = $this->sprzedawca?->asArray();
        $res['nabywca'] = $this->nabywca?->asArray();
        $res['forma_platnosci'] = $this->forma_platnosci?->getIdent();
        return $res;
    }

    
    public function getDataSprzedazy(): ?\DateTimeInterface
    {
        return $this->data_sprzedazy;
    }

    public function setDataSprzedazy(?\DateTimeInterface $data_sprzedazy): static
    {
        $this->data_sprzedazy = $data_sprzedazy;

        return $this;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(?int $type): static
    {
        $this->type = $type;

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

    public function getDataOplacenia(): ?\DateTimeInterface
    {
        return $this->data_oplacenia;
    }

    public function setDataOplacenia(?\DateTimeInterface $data_oplacenia): static
    {
        $this->data_oplacenia = $data_oplacenia;

        return $this;
    }

   

    public function getDataTermin(): ?\DateTimeInterface
    {
        return $this->data_termin;
    }

    public function setDataTermin(?\DateTimeInterface $data_termin): static
    {
        $this->data_termin = $data_termin;

        return $this;
    }

    public function getSprzedawca(): ?FakturaSprzedawca
    {
        return $this->sprzedawca;
    }

    public function setSprzedawca(?FakturaSprzedawca $sprzedawca): static
    {
        $this->sprzedawca = $sprzedawca;

        return $this;
    }

    public function getNabywca(): ?FakturaNabywca
    {
        return $this->nabywca;
    }

    public function setNabywca(?FakturaNabywca $nabywca): static
    {
        $this->nabywca = $nabywca;

        return $this;
    }

    public function getOsobaWyst(): ?string
    {
        return $this->osoba_wyst;
    }

    public function setOsobaWyst(?string $osoba_wyst): static
    {
        $this->osoba_wyst = $osoba_wyst;

        return $this;
    }

    public function getSprzedawcaIdent(): ?Kontrahent
    {
        return $this->sprzedawca_ident;
    }

    public function setSprzedawcaIdent(?Kontrahent $sprzedawca_ident): static
    {
        $this->sprzedawca_ident = $sprzedawca_ident;

        return $this;
    }

    public function getNabywcaIdent(): ?Kontrahent
    {
        return $this->nabywca_ident;
    }

    public function setNabywcaIdent(?Kontrahent $nabywca_ident): static
    {
        $this->nabywca_ident = $nabywca_ident;

        return $this;
    }

    /**
     * @return Collection<int, FakturaPozycja>
     */
    public function getPozycje(): Collection
    {
        return $this->pozycje;
    }

    public function addPozycje(FakturaPozycja $pozycje): static
    {
        if (!$this->pozycje->contains($pozycje)) {
            $this->pozycje->add($pozycje);
            $pozycje->setFaktura($this);
        }

        return $this;
    }

    public function removePozycje(FakturaPozycja $pozycje): static
    {
        if ($this->pozycje->removeElement($pozycje)) {
            // set the owning side to null (unless already changed)
            if ($pozycje->getFaktura() === $this) {
                $pozycje->setFaktura(null);
            }
        }

        return $this;
    }

}
