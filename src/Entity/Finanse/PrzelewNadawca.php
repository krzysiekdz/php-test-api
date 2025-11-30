<?php

namespace App\Entity\Finanse;

use App\Entity\BaseEntity;
use App\Repository\Finanse\PrzelewNadawcaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrzelewNadawcaRepository::class)]
#[ORM\Table(name: "t_przelew_nadawca")]
class PrzelewNadawca extends BaseEntity
{
    use tPrzelew;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    protected function getClass() { return self::class;  }
}
