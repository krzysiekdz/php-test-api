<?php

namespace App\Entity\Dokumenty;

use App\Entity\BaseEntity;
use App\Entity\tAttachment;
use App\Repository\Dokumenty\DokumentAttachRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DokumentAttachRepository::class)]
#[ORM\Table(name: "t_dokument_attach")]
class DokumentAttach extends BaseEntity
{
    use tAttachment;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    protected function getClass() { return self::class;  }
}
