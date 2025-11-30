<?php

namespace App\Entity\Finanse;

use App\Entity\BaseEntity;
use App\Repository\Finanse\FakturaSprzedawcaRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\tKontrahent;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;

#[ORM\Entity(repositoryClass: FakturaSprzedawcaRepository::class)]
#[ORM\Table(name: "t_faktura_sprzedawca")]
class FakturaSprzedawca extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tKontrahent;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    protected function getClass() { return self::class;  }

}
