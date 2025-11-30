<?php

namespace App\Entity\Dokumenty;

use App\Entity\BaseEntity;
use App\Entity\tStd;
use App\Entity\tType;
use App\Repository\Dokumenty\DokumentConfigRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DokumentConfigRepository::class)]
#[ORM\Table(name: "t_dokument_config")]
class DokumentConfig extends BaseEntity
{
    use tStd;
    use tType; //typ konfiguracji (w zależności od typu dokumentu)

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    protected function getClass() { return self::class;  }
}
