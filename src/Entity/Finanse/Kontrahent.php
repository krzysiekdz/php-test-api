<?php

namespace App\Entity\Finanse;

use App\Entity\BaseEntity;
use App\Entity\tKontrahent;
use App\Entity\tStd;
use App\Repository\Finanse\KontrahentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: KontrahentRepository::class)]
#[ORM\Table(name: "t_kontrahent")]
class Kontrahent extends BaseEntity
{
    use tStd;
    use tKontrahent;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    protected function getClass() { return self::class;  }

}
