<?php 

namespace App\Entity\Strazak;

use App\Entity\System\Jednostka;
use App\Entity\tMetadata;
use App\Entity\tDate;
use App\Entity\tStrazakRel;
use App\Entity\tType;
use App\Entity\tUserMeta;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;


trait tStrazakDoc {

    use tMetadata;
    use tUserMeta;
    use tDate;
    use tType;
    use tStrazakRel;

    #[ORM\Column(length: 255)]
    private ?string $nazwa = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_waznosci = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $numer = null;

    #[ORM\Column(length: 1024, nullable: true)]
    private ?string $uwagi = null;

    /*
        statusy:
        0 - w trakcie edycji
        1 - zatwierdzony
        2 - anulowany
    */
    protected array $statuses = [0,1,2];

    #[ORM\Column]
    private ?int $status = 0;

    #[ORM\Column(nullable: true)]
    private ?bool $czy_archiwalny = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adres = null;

    public function asArray(bool $full = true): array {
        return $this->asArray2($full);
    }

     public function asArray2(bool $full = true): array {
        $res = parent::asArray($full);
        $res['strazak'] = $this->strazak?->shortInfoArray() ?? [];
        $res['type'] = $this->type?->getIdent() ?? '';
        $res['type_name'] = $this->type?->getNazwa() ?? '';
        return $res;
    }

    public function czyNalezyDoJednostki(?Jednostka $jednostka):bool {
        return $this->strazak?->czyNalezyDoJednostki($jednostka);
    }

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getDataWaznosci(): ?\DateTimeInterface
    {
        return $this->data_waznosci;
    }

    public function setDataWaznosci(?\DateTimeInterface $data_waznosci): static
    {
        $this->data_waznosci = $data_waznosci;

        return $this;
    }

    public function getNumer(): ?string
    {
        return $this->numer;
    }

    public function setNumer(?string $numer): static
    {
        $this->numer = $numer;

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

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(int $status): static
    {
        if(!in_array($status, $this->statuses)) {
            $status = $this->statuses[0] ?? 0;
        }
        $this->status = $status;

        return $this;
    }

    public function getCzyArchiwalny(): ?bool
    {
        return $this->czy_archiwalny;
    }

    public function setCzyArchiwalny(?bool $czy_archiwalny): static
    {
        $this->czy_archiwalny = $czy_archiwalny;

        return $this;
    }

    public function getAdres(): ?string
    {
        return $this->adres;
    }

    public function setAdres(?string $adres): static
    {
        $this->adres = $adres;

        return $this;
    }

}