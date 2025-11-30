<?php 

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

trait tAddress2  {

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $wojewodztwo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $powiat = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $gmina = null;

   
    public function getWojewodztwo(): ?string
    {
        return $this->wojewodztwo;
    }

    public function setWojewodztwo(?string $wojewodztwo): static
    {
        $this->wojewodztwo = $wojewodztwo;

        return $this;
    }

    public function getPowiat(): ?string
    {
        return $this->powiat;
    }

    public function setPowiat(?string $powiat): static
    {
        $this->powiat = $powiat;

        return $this;
    }

    public function getGmina(): ?string
    {
        return $this->gmina;
    }

    public function setGmina(?string $gmina): static
    {
        $this->gmina = $gmina;

        return $this;
    }

}