<?php 

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait tDateTime {
    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date_tm_start = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $date_tm_end = null;

    public function getDateTmStart(): ?\DateTimeInterface
    {
        return $this->date_tm_start;
    }

    public function setDateTmStart(?\DateTimeInterface $date_tm_start): static
    {
        $this->date_tm_start = $date_tm_start;

        return $this;
    }

    public function getDateTmEnd(): ?\DateTimeInterface
    {
        return $this->date_tm_end;
    }

    public function setDateTmEnd(?\DateTimeInterface $date_tm_end): static
    {
        $this->date_tm_end = $date_tm_end;

        return $this;
    }
}
