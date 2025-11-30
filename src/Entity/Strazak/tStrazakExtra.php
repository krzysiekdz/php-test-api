<?php 

namespace App\Entity\Strazak;

use App\Util\ApiShow;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait tStrazakExtra  {

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_ubezp = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_badanie_okres = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_badanie_psychotech = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_szkol_bhp = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_szkol_pierwsza_pomoc = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_szkol_podst_sr = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_prawo_jazdy = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_pojazdy_uprzywil = null;


    public function getDataUbezp(): ?\DateTimeInterface
    {
        return $this->data_ubezp;
    }

    public function setDataUbezp(?\DateTimeInterface $data_ubezp): static
    {
        $this->data_ubezp = $data_ubezp;

        return $this;
    }

    public function getDataBadanieOkres(): ?\DateTimeInterface
    {
        return $this->data_badanie_okres;
    }

    public function setDataBadanieOkres(?\DateTimeInterface $data_badanie_okres): static
    {
        $this->data_badanie_okres = $data_badanie_okres;

        return $this;
    }

    public function getDataBadaniePsychotech(): ?\DateTimeInterface
    {
        return $this->data_badanie_psychotech;
    }

    public function setDataBadaniePsychotech(?\DateTimeInterface $data_badanie_psychotech): static
    {
        $this->data_badanie_psychotech = $data_badanie_psychotech;

        return $this;
    }

    public function getDataSzkolBhp(): ?\DateTimeInterface
    {
        return $this->data_szkol_bhp;
    }

    public function setDataSzkolBhp(?\DateTimeInterface $data_szkol_bhp): static
    {
        $this->data_szkol_bhp = $data_szkol_bhp;

        return $this;
    }

    public function getDataSzkolPierwszaPomoc(): ?\DateTimeInterface
    {
        return $this->data_szkol_pierwsza_pomoc;
    }

    public function setDataSzkolPierwszaPomoc(?\DateTimeInterface $data_szkol_pierwsza_pomoc): static
    {
        $this->data_szkol_pierwsza_pomoc = $data_szkol_pierwsza_pomoc;

        return $this;
    }

    public function getDataSzkolPodstSr(): ?\DateTimeInterface
    {
        return $this->data_szkol_podst_sr;
    }

    public function setDataSzkolPodstSr(?\DateTimeInterface $data_szkol_podst_sr): static
    {
        $this->data_szkol_podst_sr = $data_szkol_podst_sr;

        return $this;
    }

    public function getDataPrawoJazdy(): ?\DateTimeInterface
    {
        return $this->data_prawo_jazdy;
    }

    public function setDataPrawoJazdy(?\DateTimeInterface $data_prawo_jazdy): static
    {
        $this->data_prawo_jazdy = $data_prawo_jazdy;

        return $this;
    }

    public function getDataPojazdyUprzywil(): ?\DateTimeInterface
    {
        return $this->data_pojazdy_uprzywil;
    }

    public function setDataPojazdyUprzywil(?\DateTimeInterface $data_pojazdy_uprzywil): static
    {
        $this->data_pojazdy_uprzywil = $data_pojazdy_uprzywil;

        return $this;
    }
}