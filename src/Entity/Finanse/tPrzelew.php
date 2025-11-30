<?php

namespace App\Entity\Finanse;

use Doctrine\ORM\Mapping as ORM;
use App\Entity\Strazak\Strazak;
use App\Entity\tKontrahent;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;

trait tPrzelew 
{
    use tUserMeta;
    use tMetadata;
    use tKontrahent;

    #[ORM\ManyToOne]
    private ?Strazak $strazak = null;

    #[ORM\ManyToOne]
    private ?Kontrahent $kontrahent = null;

    public function getStrazak(): ?Strazak
    {
        return $this->strazak;
    }

    public function setStrazak(?Strazak $strazak): static
    {
        $this->strazak = $strazak;

        return $this;
    }

    public function getKontrahent(): ?Kontrahent
    {
        return $this->kontrahent;
    }

    public function setKontrahent(?Kontrahent $kontrahent): static
    {
        $this->kontrahent = $kontrahent;

        return $this;
    }
}
