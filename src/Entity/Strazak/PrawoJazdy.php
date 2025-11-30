<?php

namespace App\Entity\Strazak;

use App\Entity\BaseEntity;
use App\Repository\Strazak\PrawoJazdyRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: PrawoJazdyRepository::class)]
#[Table(name: 't_prawo_jazdy')]
class PrawoJazdy extends BaseEntity
{
    use tStrazakDoc;

    //kategoria -> nazwa; 

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'prawo_jazdy')]
    #[ORM\JoinColumn(nullable: false)]
    protected ?Strazak $strazak = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $data_wstrzymane_do = null;

   
    protected function getClass() { return PrawoJazdy::class; }

    public function getDataWstrzymaneDo(): ?\DateTimeInterface
    {
        return $this->data_wstrzymane_do;
    }

    public function setDataWstrzymaneDo(?\DateTimeInterface $data_wstrzymane_do): static
    {
        $this->data_wstrzymane_do = $data_wstrzymane_do;

        return $this;
    }

}
