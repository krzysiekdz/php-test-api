<?php

namespace App\Entity\Inwentarz;

use App\Entity\BaseEntity;
use App\Entity\tJednostkaMember;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Inwentarz\MagazynRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: MagazynRepository::class)]
#[Table(name: 't_magazyn')]
class Magazyn extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tJednostkaMember;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nazwa = null;

    public function __construct(){}

    protected function getClass() { return Magazyn::class; }

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

   
}
