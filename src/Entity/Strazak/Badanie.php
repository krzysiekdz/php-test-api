<?php

namespace App\Entity\Strazak;

use App\Entity\BaseEntity;
use App\Entity\System\Podmiot;
use App\Repository\Strazak\BadanieRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: BadanieRepository::class)]
#[Table(name: 't_badania')]
class Badanie extends BaseEntity
{
    use tStrazakDoc;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;
   
    #[ORM\ManyToOne(inversedBy: 'badania')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Strazak $strazak = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lekarz = null;

    #[ORM\ManyToOne]
    private ?Podmiot $podmiot_lekarz = null;

    
    protected function getClass() { return self::class; }

     public function asArray(bool $full = true): array {
        $res = $this->asArray2($full);
        $res['podmiot_lekarz'] = $this->podmiot_lekarz?->asArray($full) ?? (object)[];
        return $res;
    }


    public function getLekarz(): ?string
    {
        return $this->lekarz;
    }

    public function setLekarz(?string $lekarz): static
    {
        $this->lekarz = $lekarz;

        return $this;
    }

    public function getPodmiotLekarz(): ?Podmiot
    {
        return $this->podmiot_lekarz;
    }

    public function setPodmiotLekarz(?Podmiot $podmiot_lekarz): static
    {
        $this->podmiot_lekarz = $podmiot_lekarz;

        return $this;
    }

}
