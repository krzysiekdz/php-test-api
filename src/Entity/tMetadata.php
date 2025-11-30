<?php 

namespace App\Entity;

use App\Util\ApiNoCreateUpdate;
use App\Util\ApiNoList;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait tMetadata  {

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    #[ApiNoCreateUpdate] 
    // #[ApiNoList]
    private ?\DateTimeInterface $date_created = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    #[ApiNoCreateUpdate] 
    // #[ApiNoList]
    private ?\DateTimeInterface $date_edited = null;

   
    public function getDateCreated(): ?\DateTimeInterface
    {
        return $this->date_created;
    }

    public function setDateCreated(\DateTimeInterface $date_created): static
    {
        $this->date_created = $date_created;

        return $this;
    }

    public function getDateEdited(): ?\DateTimeInterface
    {
        return $this->date_edited;
    }

    public function setDateEdited(\DateTimeInterface $date_edited): static
    {
        $this->date_edited = $date_edited;

        return $this;
    }

}