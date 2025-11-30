<?php

namespace App\Entity\Dokumenty;

use App\Entity\BaseEntity;
use App\Entity\System\Grupa;
use App\Entity\tStd;
use App\Entity\tType;
use App\Repository\Dokumenty\DokumentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DokumentRepository::class)]
#[ORM\Table(name: "t_dokument")]
class Dokument extends BaseEntity
{
    use tStd;
    use tType; //typ dokumentu

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nazwa = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_dokumentu = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $uwagi = null;

    #[ORM\ManyToOne]
    private ?Grupa $grupa = null;

    #[ORM\ManyToOne]
    private ?DokumentConfig $config = null;  //jaką konfigurację pobrac, tzn założenie, że ten sam typ (type) dokumentu może mieć różne konfiguracje

    protected function getClass() { return self::class;  }

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getDataDokumentu(): ?\DateTimeInterface
    {
        return $this->data_dokumentu;
    }

    public function setDataDokumentu(?\DateTimeInterface $data_dokumentu): static
    {
        $this->data_dokumentu = $data_dokumentu;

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

    public function getGrupa(): ?Grupa
    {
        return $this->grupa;
    }

    public function setGrupa(?Grupa $grupa): static
    {
        $this->grupa = $grupa;

        return $this;
    }

    public function getConfig(): ?DokumentConfig
    {
        return $this->config;
    }

    public function setConfig(?DokumentConfig $config): static
    {
        $this->config = $config;

        return $this;
    }
}
