<?php

namespace App\Entity\Finanse;

use App\Entity\BaseEntity;
use App\Entity\tKontrahent;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Finanse\FakturaNabywcaRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FakturaNabywcaRepository::class)]
#[ORM\Table(name: "t_faktura_nabywca")]
class FakturaNabywca extends BaseEntity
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
