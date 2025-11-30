<?php 

namespace App\Entity\Strazak;

use Doctrine\ORM\Mapping as ORM;

trait tStrazakWymiary  {

   
    #[ORM\Column(nullable: true)]
    private ?float $wzrost = null;

    #[ORM\Column(nullable: true)]
    private ?float $numer_buta = null;

    #[ORM\Column(nullable: true)]
    private ?float $obwod_w_klatce_piersiowej = null;

    #[ORM\Column(nullable: true)]
    private ?float $obwod_w_pasie = null;

    #[ORM\Column(nullable: true)]
    private ?float $obwod_glowy = null;

    #[ORM\Column(nullable: true)]
    private ?float $obwod_szyi = null;

    #[ORM\Column(nullable: true)]
    private ?string $rozmiar_dloni = null;


    public function getWzrost(): ?float
    {
        return $this->wzrost;
    }

    public function setWzrost(?float $wzrost): static
    {
        $this->wzrost = $wzrost;

        return $this;
    }

    public function getNumerButa(): ?float
    {
        return $this->numer_buta;
    }

    public function setNumerButa(?float $numer_buta): static
    {
        $this->numer_buta = $numer_buta;

        return $this;
    }

    public function getObwodWKlatcePiersiowej(): ?float
    {
        return $this->obwod_w_klatce_piersiowej;
    }

    public function setObwodWKlatcePiersiowej(?float $obwod_w_klatce_piersiowej): static
    {
        $this->obwod_w_klatce_piersiowej = $obwod_w_klatce_piersiowej;

        return $this;
    }

    public function getObwodWPasie(): ?float
    {
        return $this->obwod_w_pasie;
    }

    public function setObwodWPasie(?float $obwod_w_pasie): static
    {
        $this->obwod_w_pasie = $obwod_w_pasie;

        return $this;
    }

    public function getObwodGlowy(): ?float
    {
        return $this->obwod_glowy;
    }

    public function setObwodGlowy(?float $obwod_glowy): static
    {
        $this->obwod_glowy = $obwod_glowy;

        return $this;
    }

    public function getObwodSzyi(): ?float
    {
        return $this->obwod_szyi;
    }

    public function setObwodSzyi(?float $obwod_szyi): static
    {
        $this->obwod_szyi = $obwod_szyi;

        return $this;
    }

    public function getRozmiarDloni(): ?string
    {
        return $this->rozmiar_dloni;
    }

    public function setRozmiarDloni(?string $rozmiar_dloni): static
    {
        $this->rozmiar_dloni = $rozmiar_dloni;

        return $this;
    }

}