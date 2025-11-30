<?php

namespace App\Entity\System;

use App\Entity\BaseEntity;
use App\Entity\tMetadata;
use App\Entity\Strazak\Strazak;
use App\Repository\System\UserRepository;
use App\Util\ApiFormCreate;
use App\Util\ApiNoCreateUpdate;
use App\Util\ApiNoList;
use App\Util\ApiNoOp;
use App\Util\ApiNoUpdate;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinTable;
use Doctrine\ORM\Mapping\Table;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

use Symfony\Component\Validator\Constraints as Assert;

use function App\Util\passwordValidate;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[Table(name: 't_user')]
#[UniqueEntity('email', message:'Konto o takim adresie e-mail już istnieje')] //ten constraint podczas walidacji sprawdza czy rekord o tym email juz jest w bazie
class User extends BaseEntity
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    use tMetadata;

    /*
        1 - strażak, 2 - nadzorca, 100 - super admin (my)
    */
    protected static array $types = [1,2];  //100 - nie moze byc normalnie mozliwe do ustawienia - tylko poprzez bazę danych

    /*
        0 - konto nieaktywne, 1 - konto aktywne , 2 - konto zablokowane
    */
    protected static array $statuses = [0,1,2]; 

    #[ORM\Column(length: 64)]
    #[Assert\NotBlank(message: 'Podaj imię')]
    private ?string $imie = null;

    #[ORM\Column(length: 64)]
    #[Assert\NotBlank(message: 'Podaj nazwisko')]
    private ?string $nazwisko = null;

    #[ORM\Column]
    #[ApiNoUpdate]
    private ?int $type = 1; 

    #[ORM\Column(length: 255, unique: true)] //unique:true oznacza, ze baza nie pozwoli zapisac rekordu o tej samej wartosci w tym polu
    #[Assert\Email(message: 'Podany adres e-mail jest niepoprawny')] 
    #[Assert\NotBlank(message: 'Podaj adres e-mail')]
    #[ApiNoUpdate]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[ApiNoOp]
    private ?string $password_hash = null;

    #[ApiFormCreate]
    private ?string $password = null;

    #[ORM\Column]
    #[ApiNoList]
    private ?bool $zgoda_1 = false;

    #[ORM\Column]
    #[ApiNoList]
    private ?bool $zgoda_2 = false;

    #[ORM\OneToMany(mappedBy: 'owner', targetEntity: Jednostka::class)]
    private Collection $owned;

    #[ORM\Column]
    #[ApiNoCreateUpdate]
    private ?int $status = 0;

    #[ORM\Column]
    #[ApiNoCreateUpdate] #[ApiNoList]
    private ?bool $czy_rejestracja_jednostki = false;//czy po zalogowaniu uzytkownik ma widziec formularz rejestracji jednostki

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    #[ApiNoCreateUpdate]
    private ?\DateTimeInterface $last_on_browser = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    #[ApiNoCreateUpdate]
    private ?\DateTimeInterface $last_on_mobile = null;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Strazak::class)]
    private Collection $strazacy; //powiązani strażacy z tym uzytkownikiem; ilu strazaków - do tylu jednostek nalezy ten uzytkownik
    //chcac usunac uzytkownika/strazaka z jednostki, wystarczy, ze usuniemy strazaka

    #[ORM\OneToMany(mappedBy: 'nadzorca', targetEntity: License::class)]
    private Collection $licenses; //jesli uzytkownik to nadzorca: posiadane przez niego licencje

    #[ORM\ManyToMany(targetEntity: Jednostka::class)]
    #[JoinTable(name: 't_user_jednostka')]
    private Collection $jednostki;//jeśli uzytkownik to nadzorca: jednostki do jakich przyznano mu dostęp

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Settings::class)]
    private Collection $settings;

    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Session::class)]
    private Collection $sessions;  


    public function __construct()
    {
        $this->owned = new ArrayCollection();
        $this->strazacy = new ArrayCollection();
        $this->licenses = new ArrayCollection();
        $this->jednostki = new ArrayCollection();
        $this->settings = new ArrayCollection();
        $this->sessions = new ArrayCollection();
    }

    protected function getClass() { return User::class; }

    public static function create(string $imie, string $nazwisko, string $email, string $pass, int $type = 1, int $status = 1): User {
        $u = new User();
        $u->initDefaults();
        $u->setImie($imie);
        $u->setNazwisko($nazwisko);
        $u->setEmail($email);
        $u->setPassword($pass);
        $u->setPasswordHash( $pass );
        $u->setType($type);
        $u->setStatus( $status ); 
        return $u;
    }

    public static function fromStrazak(Strazak $s):User {
        $u = new User();
        $u->initDefaults();
        $u->setImie( $s->getImie() );
        $u->setNazwisko ($s->getNazwisko() );
        $u->setEmail( $s->getEmail() );
        $u->setType( 1 );
        $u->setStatus( 0 );//konto nieaktywne - uzytkownik musi ustawic swoje haslo z linku - wtedy dopiero konto sie aktywuje
        return $u;
    }

    public function shortInfoArray(): array {
        $res = [
            'id' => $this->id,
            'imie' => $this->imie,
            'nazwisko' => $this->nazwisko,
        ];
        return $res;
    }

    public function beforeInsertToDb() {
        $this->setPasswordHash( $this->password );
    }

    public function validateBeforeInsert(): array {
        return passwordValidate( $this->password );
    }

    public function getImie(): ?string
    {
        return $this->imie;
    }

    public function setImie(string $imie): static
    {
        $this->imie = $imie;

        return $this;
    }

    public function getNazwisko(): ?string
    {
        return $this->nazwisko;
    }

    public function setNazwisko(string $nazwisko): static
    {
        $this->nazwisko = $nazwisko;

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

    public function isStrazak(): bool { return $this->type == 1; }

    public function isNadzorca(): bool { return $this->type == 2; }

    public function isSuperAdmin(): bool { return $this->type == 100; }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getPasswordHash(): ?string
    {
        return $this->password_hash;
    }

    public function setPasswordHash(?string $pass): static
    {
        $this->password_hash = sha1($pass.';alksjfk20934y5y27366*&^@') ;

        return $this;
    }

    public function getZgoda1(): ?bool
    {
        return $this->zgoda_1;
    }

    public function setZgoda1(bool $zgoda_1): static
    {
        $this->zgoda_1 = $zgoda_1;

        return $this;
    }

    public function getZgoda2(): ?bool
    {
        return $this->zgoda_2;
    }

    public function setZgoda2(bool $zgoda_2): static
    {
        $this->zgoda_2 = $zgoda_2;

        return $this;
    }

    /**
     * @return Collection<int, Jednostka>
     */
    public function getOwned(): Collection
    {
        return $this->owned;
    }

    public function addOwned(Jednostka $owned): static
    {
        if (!$this->owned->contains($owned)) {
            $this->owned->add($owned);
            $owned->setOwner($this);
        }

        return $this;
    }

    public function removeOwned(Jednostka $owned): static
    {
        if ($this->owned->removeElement($owned)) {
            // set the owning side to null (unless already changed)
            if ($owned->getOwner() === $this) {
                $owned->setOwner(null);
            }
        }

        return $this;
    }

    public function czyWlasciciel(Jednostka $j): bool {
        if( $this->owned->count() > 0 ) {
            $owned = $this->owned->get(0);
            if( $owned->getId() == $j->getId() ) return true;
        }
        return false;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(int $status): static
    {
        if(!in_array($status, self::$statuses)) {
            $status = self::$statuses[0];
        }
        $this->status = $status;

        return $this;
    }

    public function isActive():bool {
        return $this->status == 1;
    }

    public function isNotActive():bool {
        return $this->status == 0;
    }

    public function isBlocked():bool {
        return $this->status == 2;
    }

    public function getCzyRejestracjaJednostki(): ?bool
    {
        return $this->czy_rejestracja_jednostki;
    }

    public function setCzyRejestracjaJednostki(bool $czy_rejestracja_jednostki): static
    {
        $this->czy_rejestracja_jednostki = $czy_rejestracja_jednostki;

        return $this;
    }

    public function getLastOnBrowser(): ?\DateTimeInterface
    {
        return $this->last_on_browser;
    }

    public function setLastOnBrowser(?\DateTimeInterface $last_on_browser): static
    {
        $this->last_on_browser = $last_on_browser;

        return $this;
    }

    public function getLastOnMobile(): ?\DateTimeInterface
    {
        return $this->last_on_mobile;
    }

    public function setLastOnMobile(?\DateTimeInterface $last_on_mobile): static
    {
        $this->last_on_mobile = $last_on_mobile;

        return $this;
    }

    /**
     * @return Collection<int, Strazak>
     */
    public function getStrazacy(): Collection
    {
        return $this->strazacy;
    }

    public function addStrazacy(Strazak $s): static
    {
        if (!$this->strazacy->contains($s)) {
            $this->strazacy->add($s);
            $s->setUser($this);
        }

        return $this;
    }

    public function removeStrazacy(Strazak $strazacy): static
    {
        if ($this->strazacy->removeElement($strazacy)) {
            // set the owning side to null (unless already changed)
            if ($strazacy->getUser() === $this) {
                $strazacy->setUser(null);
            }
        }

        return $this;
    }

    public function getStrazakWJednostce(?Jednostka $jednostka): ?Strazak {
        if( !$jednostka ) return null;
        foreach( $this->strazacy as $s ) {
            if( $s->getJednostka()->getId() == $jednostka->getId() ) return $s;
        }
        return null;
    }

    public function czyNalezyDoJednostki(?Jednostka $j): bool {
        if(!$j) return false;
        
        if( $this->isStrazak() ) {
            foreach( $this->strazacy as $s ) {
                if( $s->getJednostka()->getId() == $j->getId() ) return true;
            }
            return false;
        }
        else if ( $this->isNadzorca() ) {
            foreach( $this->jednostki as $jedn ) {
                if( $jedn->getId() == $j->getId() ) return true;
            }
            return false;
        }
        return false;
    }

    public function getDowolnaJednostka(): ?Jednostka {
        if( $this->isStrazak() && $this->strazacy->count() > 0 ) {//jeśli to strażak
            return $this->strazacy->get(0)->getJednostka();
        }
        else if ( $this->isNadzorca() && $this->getJednostki()->count() > 0 ) { //jeśli to nadzorca
            return $this->getJednostki()->get(0);
        }
        else return null;
    }

    public function hasActiveLicense(): bool {
        foreach( $this->licenses as $lic ) {
            if( $lic->isValid() ) return true;
        }
        return false;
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
            $license->setNadzorca($this);
        }

        return $this;
    }

    public function removeLicense(License $license): static
    {
        if ($this->licenses->removeElement($license)) {
            // set the owning side to null (unless already changed)
            if ($license->getNadzorca() === $this) {
                $license->setNadzorca(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Jednostka>
     */
    public function getJednostki(): Collection
    {
        return $this->jednostki;
    }

    public function addJednostka(Jednostka $j): static
    {
        if (!$this->jednostki->contains($j)) {
            $this->jednostki->add($j);
        }

        return $this;
    }

    public function removeJednostka(Jednostka $j): static
    {
        $this->jednostki->removeElement($j);

        return $this;
    }

    /**
     * @return Collection<int, Settings>
     */
    public function getSettings(): Collection
    {
        return $this->settings;
    }

    public function addSetting(Settings $s): static
    {
        if (!$this->settings->contains($s)) {
            $this->settings->add($s);
        }

        return $this;
    }

    public function removeSetting(Settings $s): static
    {
        $this->settings->removeElement($s);

        return $this;
    }

    /**
     * @return Collection<int, Session>
     */
    public function getSessions(): Collection
    {
        return $this->sessions;
    }

    public function addSession(Session $session): static
    {
        if (!$this->sessions->contains($session)) {
            $this->sessions->add($session);
            $session->setUser($this);
        }

        return $this;
    }

    public function removeSession(Session $session): static
    {
        if ($this->sessions->removeElement($session)) {
            // set the owning side to null (unless already changed)
            if ($session->getUser() === $this) {
                $session->setUser(null);
            }
        }

        return $this;
    }

}


