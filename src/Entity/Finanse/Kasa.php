<?php

namespace App\Entity\Finanse;

use App\Entity\BaseEntity;
use App\Entity\tSimpleDoc;
use App\Entity\tStd;
use App\Repository\Finanse\KasaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: KasaRepository::class)]
#[ORM\Table(name: "t_kasa")]
class Kasa extends BaseEntity
{
    use tStd;
    use tSimpleDoc;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column]
    private ?int $typ = null;  // 10 - KP, 11 - BP, 20 - KW, 21 - BW

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?PrzelewOdbiorca $odbiorca = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?PrzelewNadawca $nadawca = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_przelewu = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_zaksiegowania = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $tytul = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_transakcji = null;   

    
    protected function getClass() { return self::class;  }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['odbiorca'] = $this->odbiorca?->asArray();
        $res['nadawca'] = $this->nadawca?->asArray();
        $res['forma_platnosci'] = $this->forma_platnosci?->getIdent();
        return $res;
    }

    public function getTyp(): ?int
    {
        return $this->typ;
    }

    public function setTyp(int $typ): static
    {
        $this->typ = $typ;

        return $this;
    }

    public function getOdbiorca(): ?PrzelewOdbiorca
    {
        return $this->odbiorca;
    }

    public function setOdbiorca(?PrzelewOdbiorca $odbiorca): static
    {
        $this->odbiorca = $odbiorca;

        return $this;
    }

    public function getNadawca(): ?PrzelewNadawca
    {
        return $this->nadawca;
    }

    public function setNadawca(?PrzelewNadawca $nadawca): static
    {
        $this->nadawca = $nadawca;

        return $this;
    }

    public function getDataPrzelewu(): ?\DateTimeInterface
    {
        return $this->data_przelewu;
    }

    public function setDataPrzelewu(?\DateTimeInterface $data_przelewu): static
    {
        $this->data_przelewu = $data_przelewu;

        return $this;
    }

    public function getDataZaksiegowania(): ?\DateTimeInterface
    {
        return $this->data_zaksiegowania;
    }

    public function setDataZaksiegowania(?\DateTimeInterface $data_zaksiegowania): static
    {
        $this->data_zaksiegowania = $data_zaksiegowania;

        return $this;
    }

    public function getTytul(): ?string
    {
        return $this->tytul;
    }

    public function setTytul(?string $tytul): static
    {
        $this->tytul = $tytul;

        return $this;
    }

    public function getNrTransakcji(): ?string
    {
        return $this->nr_transakcji;
    }

    public function setNrTransakcji(?string $nr_transakcji): static
    {
        $this->nr_transakcji = $nr_transakcji;

        return $this;
    }
}
