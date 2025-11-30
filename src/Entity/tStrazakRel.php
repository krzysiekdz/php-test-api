<?php 

namespace App\Entity;

use App\Entity\Strazak\Strazak;

trait tStrazakRel {

    // protected ?Strazak $strazak = null;  
    
    public function getStrazak(): ?Strazak
    {
        return $this->strazak;
    }

    public function setStrazak(?Strazak $strazak): static
    {
        $this->strazak = $strazak;

        return $this;
    }
}