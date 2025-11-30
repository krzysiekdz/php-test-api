<?php

namespace App\Entity\Strazak;

use App\Entity\BaseEntity;
use App\Entity\tAttachment;
use App\Entity\tStrazakRel;
use App\Repository\Strazak\StrazakAttachRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: StrazakAttachRepository::class)]
#[Table(name: 't_strazak_attach')]
class StrazakAttach extends BaseEntity
{
    use tAttachment;
    use tStrazakRel;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

   
    #[ORM\ManyToOne(inversedBy: 'attachments')]
    #[ORM\JoinColumn(nullable: false)]
    protected ?Strazak $strazak = null;

    protected function getClass() { return StrazakAttach::class; }

    /*
        type = 1 - zdjecie strażaka
    */
    
}
