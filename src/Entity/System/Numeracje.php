<?php

namespace App\Entity\System;

use App\Entity\BaseEntity;
use App\Entity\tJednostkaMember;
use App\Repository\System\NumeracjeRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: NumeracjeRepository::class)]
#[Table(name: 't_numeracje')]
class Numeracje extends BaseEntity
{
    use tJednostkaMember;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $sprzet_barcode = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $sprzet_nr_inwent = null;

    // year, month, number 
    // #[ORM\Column(length: 255, nullable: true, options: ['default' => 'CONCAT(YEAR(NOW()), \'/\', MONTH(NOW()), \'/1\')'])]
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_wyjazdu = null;

    public function __construct()
    {
        // Set default value at entity creation time
        // $this->nr_wyjazdu = date('Y') . '/1';
    }

    protected function getClass() { return Numeracje::class; }

    // #[ORM\PrePersist]
    // public function setDefaults(): void
    // {
    //     // Set default values before persisting to database
    //     if ($this->nr_wyjazdu === null) {
    //         $this->nr_wyjazdu = date('Y') . '/1';
    //     }
    // }

    public function getSprzetBarcode(): ?string
    {
        return $this->sprzet_barcode;
    }

    public function setSprzetBarcode(?string $sprzet_barcode): static
    {
        $this->sprzet_barcode = $sprzet_barcode;

        return $this;
    }

    public function getSprzetNrInwent(): ?string
    {
        return $this->sprzet_nr_inwent;
    }

    public function setSprzetNrInwent(?string $sprzet_nr_inwent): static
    {
        $this->sprzet_nr_inwent = $sprzet_nr_inwent;

        return $this;
    }

    public function getNrWyjazdu(): ?string
    {
        return $this->nr_wyjazdu;
    }

    public function setNrWyjazdu(?string $nr_wyjazdu): static
    {
        $this->nr_wyjazdu = $nr_wyjazdu;

        return $this;
    }
}
