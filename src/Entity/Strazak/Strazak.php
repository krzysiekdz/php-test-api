<?php

namespace App\Entity\Strazak;

use App\Entity\Inwentarz\StrazakSprzet;
use App\Entity\tAddress;
use App\Entity\BaseEntity;
use App\Entity\tContact;
use App\Entity\tMetadata;
use App\Entity\System\Jednostka;
use App\Entity\System\Settings;
use App\Entity\System\User;
use App\Entity\tImgUrl;
use App\Entity\tUserMeta;
use App\Repository\Strazak\StrazakRepository;
use App\Util\ApiNoCreateUpdate;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: StrazakRepository::class)]
#[Table(name: 't_strazak')]
class Strazak extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tContact;
    use tAddress;
    use tDaneOsobowe;
    use tDaneStrazackie;
    use tStrazakWymiary;
    use tStrazakExtra;
    use tImgUrl;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;
   
    #[ORM\ManyToOne(inversedBy: 'strazacy')]
    private ?User $user = null; //powiązany użytkownik

    #[ORM\ManyToOne(inversedBy: 'strazacy')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Jednostka $jednostka = null; //jednostka do jakiej należy strażak

    /*
        uprawnienia: 
        1 - admin jednostki (pełne uprawnienia) + właściciel, 
        2 - admin jednostki (wybiórcze), 
        3 - zwykły (minimalne)
    */
    public static array $roles = [3, 2, 1]; 

    #[ORM\Column]
    #[ApiNoCreateUpdate]
    private ?int $role = 3;//domyslna rola - podstawowa

    /*
        statusy:
        0 - aktywny/normalny
        1 - zablokowany - brak dostepu do aplikacji
    */
    public static array $statuses = [0, 1]; 

    #[ORM\Column]
    #[ApiNoCreateUpdate]
    private ?int $status = 0;

    #[ORM\OneToMany(mappedBy: 'strazak', targetEntity: Settings::class, cascade: ['remove'], orphanRemoval: true)]
    private Collection $settings;

    #[ORM\OneToMany(mappedBy: 'strazak', targetEntity: Badanie::class, orphanRemoval: true, cascade: ['remove'])]
    private Collection $badania;

    #[ORM\OneToMany(mappedBy: 'strazak', targetEntity: Szkolenie::class, orphanRemoval: true, cascade: ['remove'])]
    private Collection $szkolenia;

    #[ORM\OneToMany(mappedBy: 'strazak', targetEntity: Ubezpieczenie::class, orphanRemoval: true, cascade: ['remove'])]
    private Collection $ubezpieczenia;

    #[ORM\OneToMany(mappedBy: 'strazak', targetEntity: PrawoJazdy::class, cascade: ['remove'], orphanRemoval: true)]
    private Collection $prawo_jazdy;

    #[ORM\OneToMany(mappedBy: 'strazak', targetEntity: StrazakAttach::class, orphanRemoval: true, cascade: ['remove'])]
    private Collection $attachments;

    #[ORM\OneToMany(mappedBy: 'strazak', targetEntity: StrazakSprzet::class, cascade: ['remove'], orphanRemoval: true)]
    private Collection $sprzet;

    

    // protected $dictFields = ['stopien', 'wyksztalcenie', 'zarzad', 'komisja'];

    public function __construct()
    {
        $this->settings = new ArrayCollection();
        $this->badania = new ArrayCollection();
        $this->szkolenia = new ArrayCollection();
        $this->ubezpieczenia = new ArrayCollection();
        $this->attachments = new ArrayCollection();
        $this->sprzet = new ArrayCollection();
        $this->prawo_jazdy = new ArrayCollection();
    }

    protected function getClass() { return Strazak::class; }

    public static function fromUser(User $user):Strazak {
        $s = new Strazak();
        $s->userInitDefaults( $user );

        $s->setImie( $user->getImie() );
        $s->setNazwisko( $user->getNazwisko() );
        $s->setEmail( $user->getEmail() );
        $s->setUser( $user );
        
        return $s;
    }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        // $res['jednostka_id'] =  $this->jednostka->getId() ;
        $res['user_status'] = $this->user?->getStatus() ?? 0;
        $res['session_active'] = false;
        foreach( $this->user?->getSessions() ?? [] as $sess ) {
            if( $sess->isValid() ) {
                $res['session_active'] = true;
                break;
            }
        }
        $res['stopien'] = $this->getStopien()?->getIdent();
        $res['wyksztalcenie'] = $this->getWyksztalcenie()?->getIdent();
        $res['zarzad'] = $this->getZarzad()?->getIdent();
        $res['komisja'] = $this->getKomisja()?->getIdent();
        return $res;
    }

    public function shortInfoArray(): array {
        $res = [
            'imie' => $this->getImie(),
            'nazwisko' => $this->getNazwisko(),
            'numer_legitymacji' => $this->getNumerLegitymacji(),
            'id' => $this->getId(),
            'email' => $this->getEmail(),
            'img_url' => $this->getImgUrl(),
            'in_actions' => $this->getInActions(),
        ];
        return $res;
    }

   
    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getJednostka(): ?Jednostka
    {
        return $this->jednostka;
    }

    public function setJednostka(?Jednostka $jednostka): static
    {
        $this->jednostka = $jednostka;

        return $this;
    }

    public function czyNalezyDoJednostki(?Jednostka $jednostka):bool {
        return $this->jednostka->getId() == $jednostka?->getId();
    }

    public function getRole(): ?int
    {
        return $this->role;
    }

    public function setRole(int $role): static
    {
        if( !in_array( $role, self::$roles )) {
            $role = self::$roles[0];
        }
        $this->role = $role;

        return $this;
    }

    public function isWlasciciel(): bool { return $this->role == 1; }

    public function isLowerAdmin(): bool { return $this->role == 2; }

    public function isAdmin(): bool { return $this->role == 1 || $this->role == 2; }

    public function isZwyklyStrazak(): bool { return $this->role == 3; }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(int $status): static
    {
        if( !in_array( $status, self::$statuses )) {
            $status = self::$statuses[0];
        }
        $this->status = $status;

        return $this;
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
            $setting->setStrazak($this);
        }

        return $this;
    }

    public function removeSetting(Settings $setting): static
    {
        if ($this->settings->removeElement($setting)) {
            // set the owning side to null (unless already changed)
            if ($setting->getStrazak() === $this) {
                $setting->setStrazak(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Badanie>
     */
    public function getBadania(): Collection
    {
        return $this->badania;
    }

    public function addBadanie(Badanie $b): static
    {
        if (!$this->badania->contains($b)) {
            $this->badania->add($b);
            $b->setStrazak($this);
        }

        return $this;
    }

    public function removeBadanie(Badanie $b): static
    {
        if ($this->badania->removeElement($b)) {
            // set the owning side to null (unless already changed)
            if ($b->getStrazak() === $this) {
                $b->setStrazak(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Szkolenie>
     */
    public function getSzkolenia(): Collection
    {
        return $this->szkolenia;
    }

    public function addSzkolenie(Szkolenie $sz): static
    {
        if (!$this->szkolenia->contains($sz)) {
            $this->szkolenia->add($sz);
            $sz->setStrazak($this);
        }

        return $this;
    }

    public function removeSzkolenie(Szkolenie $sz): static
    {
        if ($this->szkolenia->removeElement($sz)) {
            // set the owning side to null (unless already changed)
            if ($sz->getStrazak() === $this) {
                $sz->setStrazak(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Ubezpieczenie>
     */
    public function getUbezpieczenia(): Collection
    {
        return $this->ubezpieczenia;
    }

    public function addUbezpieczenie(Ubezpieczenie $u): static
    {
        if (!$this->ubezpieczenia->contains($u)) {
            $this->ubezpieczenia->add($u);
            $u->setStrazak($this);
        }

        return $this;
    }

    public function removeUbezpieczenie(Ubezpieczenie $u): static
    {
        if ($this->ubezpieczenia->removeElement($u)) {
            // set the owning side to null (unless already changed)
            if ($u->getStrazak() === $this) {
                $u->setStrazak(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, PrawoJazdy>
     */
    public function getPrawoJazdy(): Collection
    {
        return $this->prawo_jazdy;
    }

    public function addPrawoJazdy(PrawoJazdy $u): static
    {
        if (!$this->prawo_jazdy->contains($u)) {
            $this->prawo_jazdy->add($u);
            $u->setStrazak($this);
        }

        return $this;
    }

    public function removePrawoJazdy(PrawoJazdy $u): static
    {
        if ($this->prawo_jazdy->removeElement($u)) {
            // set the owning side to null (unless already changed)
            if ($u->getStrazak() === $this) {
                $u->setStrazak(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, StrazakAttach>
     */
    public function getAttachments(): Collection
    {
        return $this->attachments;
    }

    public function addAttachment(StrazakAttach $attachment): static
    {
        if (!$this->attachments->contains($attachment)) {
            $this->attachments->add($attachment);
            $attachment->setStrazak($this);
        }

        return $this;
    }

    public function getAttachmentOfType($type = 1): ?StrazakAttach
    {
        foreach($this->attachments as $a) {
            if($a->getType() == $type) return $a;
        }
        return null;
    }

    public function removeAttachment(StrazakAttach $attachment): static
    {
        if ($this->attachments->removeElement($attachment)) {
            // set the owning side to null (unless already changed)
            if ($attachment->getStrazak() === $this) {
                $attachment->setStrazak(null);
            }
        }

        return $this;
    }

    // public function getAttachImg(): StrazakAttach
    // {
    //     foreach( $this->attachments as $attach ) {
    //         /** @var StrazakAttach */ $a = $attach;
    //         if( $a->getType() == 1 && $a->getStatus() == 2) {

    //         }
    //     }
    // }

    /**
     * @return Collection<int, StrazakSprzet>
     */
    public function getSprzet(): Collection
    {
        return $this->sprzet;
    }

    public function addSprzet(StrazakSprzet $sprzet): static
    {
        if (!$this->sprzet->contains($sprzet)) {
            $this->sprzet->add($sprzet);
            $sprzet->setStrazak($this);
        }

        return $this;
    }

    public function removeSprzet(StrazakSprzet $sprzet): static
    {
        if ($this->sprzet->removeElement($sprzet)) {
            // set the owning side to null (unless already changed)
            if ($sprzet->getStrazak() === $this) {
                $sprzet->setStrazak(null);
            }
        }

        return $this;
    }

    
}
