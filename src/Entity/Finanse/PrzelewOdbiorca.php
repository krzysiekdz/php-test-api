<?php

namespace App\Entity\Finanse;

use App\Entity\BaseEntity;
use App\Repository\Finanse\PrzelewOdbiorcaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrzelewOdbiorcaRepository::class)]
#[ORM\Table(name: "t_przelew_odbiorca")]
class PrzelewOdbiorca extends BaseEntity
{
    use tPrzelew;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    protected function getClass() { return self::class;  }
}
