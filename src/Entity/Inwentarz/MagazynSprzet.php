<?php

namespace App\Entity\Inwentarz;

use App\Entity\BaseEntity;
use App\Entity\System\Jednostka;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Inwentarz\MagazynSprzetRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: MagazynSprzetRepository::class)]
#[Table(name: 't_magazyn_sprzet')]
class MagazynSprzet extends BaseEntity
{
    use tMetadata;
    use tUserMeta;
    use tSprzetRel;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\JoinColumn(nullable: false)]
    #[ORM\ManyToOne]
    private ?Magazyn $magazyn = null;

    #[ORM\ManyToOne(inversedBy: 'magazyny')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Sprzet $sprzet = null;

    protected function getClass() { return MagazynSprzet::class; }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res = array_merge( $res, $this->arraySprzetRel() );
        return $res;
    }

    public function getJednostka(): ?Jednostka {
        return $this->magazyn?->getJednostka();
    }

}
