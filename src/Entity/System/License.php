<?php

namespace App\Entity\System;

use App\Entity\BaseEntity;
use App\Entity\tMetadata;
use App\Repository\System\LicenseRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: LicenseRepository::class)]
#[Table(name: 't_license')]
class License extends BaseEntity
{
    use tMetadata;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    protected static array $types = [1, 2]; // 1 - licencja dla jednostki; 2 - lic dla nadzorcy

    #[ORM\Column]
    private ?int $type = 1;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $data_waznosci = null;

    #[ORM\ManyToOne(inversedBy: 'licenses')]
    private ?Jednostka $jednostka = null; // jednostka dla jakiej przypisana jest licencja; moze byc null

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nazwa = null;

    #[ORM\Column(length: 255)]
    private ?string $kod = null;

    #[ORM\ManyToOne(inversedBy: 'licenses')]
    private ?User $nadzorca = null; //nadzorca dla ktorego przypisana jest licencja; moze byc null

    public static $statuses = [0 , 1]; //0 - nieaktywna; 1 - aktywna

    #[ORM\Column]
    private ?int $status = 1;


    public static function create(int $type = 1, int $days = 30): License {
        $lic = new License();
        $lic->initDefaults();
        $lic->setType( $type );
        $data_wazn = new \DateTime('now');
        $data_wazn->add( new \DateInterval("P{$days}D") );
        $lic->setDataWaznosci( $data_wazn );
        if( $type == 1 ) $lic->setNazwa('Licencja dla Jednostki OSP');
        else $lic->setNazwa('Licencja dla nadzorcy OSP');
        $lic->setKod( $lic->getNazwa() );

        return $lic;
    }

    protected function getClass() { return License::class; }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(int $type): static
    {
        if( !in_array($type, self::$types)) {
            $type = self::$types[0];
        }
        $this->type = $type;

        return $this;
    }

    public function getDataWaznosci(): ?\DateTimeInterface
    {
        return $this->data_waznosci;
    }

    public function setDataWaznosci(\DateTimeInterface $data_waznosci): static
    {
        $this->data_waznosci = $data_waznosci;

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

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(?string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getKod(): ?string
    {
        return $this->kod;
    }

    public function setKod(string $seed): static
    {
        $this->kod =  substr( sha1( $seed . '_)_*HDDFHl;xknv' . time() ), 0, 8 );

        return $this;
    }

    public function getNadzorca(): ?User
    {
        return $this->nadzorca;
    }

    public function setNadzorca(?User $nadzorca): static
    {
        $this->nadzorca = $nadzorca;

        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(int $status): static
    {
        if( !in_array($status, self::$statuses)) {
            $status = self::$statuses[0];
        }
        $this->status = $status;

        return $this;
    }

    public function isValid(): bool {
        return ( strtotime( $this->data_waznosci->format('Y-m-d') ) - time() + 24*3600 ) > 0;
    }
}
