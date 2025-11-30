<?php 

namespace App\Entity;

use App\Entity\System\Dict;
use App\Util\ApiNoCreateUpdate;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\JoinColumn;

trait tType {
   
    #[ORM\ManyToOne]
    #[JoinColumn(referencedColumnName: 'ident', nullable: true)]
    #[ApiNoCreateUpdate]
    private ?Dict $type = null;

   
    public function getType(): ?Dict
    {
        return $this->type;
    }

    public function setType(?Dict $type): static
    {
        $this->type = $type;

        return $this;
    }
    
}