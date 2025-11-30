<?php

namespace App\Entity\System;

use App\Entity\tAddress;
use App\Entity\tAddress2;
use App\Entity\BaseEntity;
use App\Entity\tContact;
use App\Entity\tMetadata;
use App\Entity\Strazak\Strazak;
use App\Entity\tUserMeta;
use App\Repository\System\JednostkaRepository;
use App\Util\ApiNoCreateUpdate;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: JednostkaRepository::class)]
#[Table(name: 't_jednostka')]
#[UniqueEntity('full_name', message:'Taka jednostka OSP już istnieje')] 
class Jednostka extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tAddress;
    use tAddress2;
    use tContact;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Assert\NotBlank(message: 'Podaj pełną nazwę Jednostki OSP')]
    #[Assert\Length(min: 12, minMessage: 'Pełna nazwa Jednostki OSP musi zawierać przynajmniej 12 znaków')]
    private ?string $full_name = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Podaj skróconą nazwę Jednostki OSP')]
    #[Assert\Length(min: 6, minMessage: 'Skrócona nazwa Jednostki OSP musi zawierać przynajmniej 6 znaków')]
    private ?string $short_name = null;

    protected static array $types = [1]; //1 - zwykła; inny typ na razie nie potrzebny

    #[ORM\Column]
    #[ApiNoCreateUpdate]
    private ?int $type = 1;

    #[ORM\ManyToOne(inversedBy: 'owned')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $owner = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_zalozenia = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nip = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $psp = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $skrot = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $regon = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $krs = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_rach_bank = null;

    #[ORM\Column(nullable: true)]
    private ?bool $czy_ksrg = null;

    #[ORM\OneToMany(mappedBy: 'jednostka', targetEntity: Strazak::class)]
    private Collection $strazacy; //strazacy należący do tej jednostki

    #[ORM\OneToMany(mappedBy: 'jednostka', targetEntity: License::class,  cascade: ['persist', 'remove'] )]
    private Collection $licenses; // licencje należące do tej jednostki; przeważnie to 1 licencja

    #[ORM\OneToMany(mappedBy: 'jednostka', targetEntity: Settings::class)]
    private Collection $settings; 

    public function __construct()
    {
        $this->strazacy = new ArrayCollection();
        $this->licenses = new ArrayCollection();
        $this->settings = new ArrayCollection();
    }

    protected function getClass() { return Jednostka::class; }

    public function getFullName(): ?string
    {
        return $this->full_name;
    }

    public function setFullName(string $full_name): static
    {
        $this->full_name = $full_name;

        return $this;
    }

    public function getShortName(): ?string
    {
        return $this->short_name;
    }

    public function setShortName(string $short_name): static
    {
        $this->short_name = $short_name;

        return $this;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(int $type): static
    {
        if(!in_array($type, self::$types)) {
            $type = self::$types[0];
        }
        $this->type = $type;

        return $this;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(?User $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

    public function getDataZalozenia(): ?\DateTimeInterface
    {
        return $this->data_zalozenia;
    }

    public function setDataZalozenia(?\DateTimeInterface $data_zalozenia): static
    {
        $this->data_zalozenia = $data_zalozenia;

        return $this;
    }


    public function getNip(): ?string
    {
        return $this->nip;
    }

    public function setNip(?string $nip): static
    {
        $this->nip = $nip;

        return $this;
    }

    public function getRegon(): ?string
    {
        return $this->regon;
    }

    public function setRegon(?string $regon): static
    {
        $this->regon = $regon;

        return $this;
    }

    public function getKrs(): ?string
    {
        return $this->krs;
    }

    public function setKrs(?string $krs): static
    {
        $this->krs = $krs;

        return $this;
    }


    public function getNrRachBank(): ?string
    {
        return $this->nr_rach_bank;
    }

    public function setNrRachBank(?string $nr_rach_bank): static
    {
        $this->nr_rach_bank = $nr_rach_bank;

        return $this;
    }

    public function getCzyKsrg(): ?bool
    {
        return $this->czy_ksrg;
    }

    public function setCzyKsrg(?bool $czy_ksrg): static
    {
        $this->czy_ksrg = $czy_ksrg;

        return $this;
    }

    /**
     * @return Collection<int, Strazak>
     */
    public function getStrazacy(): Collection
    {
        return $this->strazacy;
    }

    public function addStrazacy(Strazak $strazacy): static
    {
        if (!$this->strazacy->contains($strazacy)) {
            $this->strazacy->add($strazacy);
            $strazacy->setJednostka($this);
        }

        return $this;
    }

    public function removeStrazacy(Strazak $strazacy): static
    {
        if ($this->strazacy->removeElement($strazacy)) {
            // set the owning side to null (unless already changed)
            if ($strazacy->getJednostka() === $this) {
                $strazacy->setJednostka(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, License>
     */
    public function getLicenses(): Collection
    {
        return $this->licenses;
    }

    public function addLicense(License $license): static
    {
        if (!$this->licenses->contains($license)) {
            $this->licenses->add($license);
            $license->setJednostka($this);
        }

        return $this;
    }

    public function removeLicense(License $license): static
    {
        if ($this->licenses->removeElement($license)) {
            // set the owning side to null (unless already changed)
            if ($license->getJednostka() === $this) {
                $license->setJednostka(null);
            }
        }

        return $this;
    }

    public function hasActiveLicense(): bool {
        foreach( $this->licenses as $lic ) {
            if( $lic->isValid() ) return true;
        }
        return false;
    }

    /**
     * @return Collection<int, Settings>
     */
    public function getSettings(): Collection
    {
        return $this->settings;
    }

    public function addSetting(Settings $setting): static
    {
        if (!$this->settings->contains($setting)) {
            $this->settings->add($setting);
            $setting->setJednostka($this);
        }

        return $this;
    }

    public function removeSetting(Settings $setting): static
    {
        if ($this->settings->removeElement($setting)) {
            // set the owning side to null (unless already changed)
            if ($setting->getJednostka() === $this) {
                $setting->setJednostka(null);
            }
        }

        return $this;
    }

    public function getPsp(): ?string
    {
        return $this->psp;
    }

    public function setPsp(?string $psp): static
    {
        $this->psp = $psp;

        return $this;
    }

    public function getSkrot(): ?string
    {
        return $this->skrot;
    }

    public function setSkrot(?string $skrot): static
    {
        $this->skrot = $skrot;

        return $this;
    }
}
