<?php 

namespace App\Entity\Strazak;

use App\Entity\System\Dict;
use App\Util\ApiNoCreateUpdate;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;

use Symfony\Component\Validator\Constraints as Assert;

trait tDaneOsobowe  {

    #[ORM\Column(length: 64)]
    #[Assert\NotBlank(message: 'Należy podać imię')]
    #[Assert\Length(min:2, minMessage: 'Podano zbyt krótkie imię')]
    private ?string $imie = null;

    #[ORM\Column(length: 64)]
    #[Assert\NotBlank(message: 'Należy podać nazwisko')]
    #[Assert\Length(min:2, minMessage: 'Podano zbyt krótkie nazwisko')]
    private ?string $nazwisko = null;

    #[ORM\Column(length: 64, nullable: true)]
    private ?string $drugie_imie = null;

    #[ORM\Column(nullable: true)]
    private ?bool $is_man = null; //czy mężczyzna

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_urodzenia = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $miejsce_urodzenia = null;

    #[ORM\Column(length: 64, nullable: true)]
    private ?string $pesel = null;

    #[ORM\Column(length: 64, nullable: true)]
    private ?string $imie_ojca = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $zawod = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $miejsce_pracy = null;

    #[ORM\ManyToOne]
    #[JoinColumn(referencedColumnName: 'ident')]
    #[ApiNoCreateUpdate]
    private ?Dict $wyksztalcenie = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $konto_bankowe = null;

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

    public function getDrugieImie(): ?string
    {
        return $this->drugie_imie;
    }

    public function setDrugieImie(?string $drugie_imie): static
    {
        $this->drugie_imie = $drugie_imie;

        return $this;
    }

    public function getDataUrodzenia(): ?\DateTimeInterface
    {
        return $this->data_urodzenia;
    }

    public function setDataUrodzenia(?\DateTimeInterface $data_urodzenia): static
    {
        $this->data_urodzenia = $data_urodzenia;

        return $this;
    }

    public function getMiejsceUrodzenia(): ?string
    {
        return $this->miejsce_urodzenia;
    }

    public function setMiejsceUrodzenia(?string $miejsce_urodzenia): static
    {
        $this->miejsce_urodzenia = $miejsce_urodzenia;

        return $this;
    }

    public function getPesel(): ?string
    {
        return $this->pesel;
    }

    public function setPesel(?string $pesel): static
    {
        $this->pesel = $pesel;

        return $this;
    }

    public function getImieOjca(): ?string
    {
        return $this->imie_ojca;
    }

    public function setImieOjca(?string $imie_ojca): static
    {
        $this->imie_ojca = $imie_ojca;

        return $this;
    }

    public function getZawod(): ?string
    {
        return $this->zawod;
    }

    public function setZawod(?string $zawod): static
    {
        $this->zawod = $zawod;

        return $this;
    }

    public function getMiejscePracy(): ?string
    {
        return $this->miejsce_pracy;
    }

    public function setMiejscePracy(?string $miejsce_pracy): static
    {
        $this->miejsce_pracy = $miejsce_pracy;

        return $this;
    }

    public function getIsMan(): ?bool
    {
        return $this->is_man;
    }

    public function setIsMan(?bool $is_man): static
    {
        $this->is_man = $is_man;

        return $this;
    }

    public function getWyksztalcenie(): ?Dict
    {
        return $this->wyksztalcenie;
    }

    public function setWyksztalcenie(?Dict $wyksztalcenie): static
    {
        $this->wyksztalcenie = $wyksztalcenie;

        return $this;
    }

    public function getKontoBankowe(): ?string
    {
        return $this->konto_bankowe;
    }

    public function setKontoBankowe(?string $v): static
    {
        $this->konto_bankowe = $v;

        return $this;
    }
}