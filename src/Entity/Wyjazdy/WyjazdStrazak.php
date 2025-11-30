<?php

namespace App\Entity\Wyjazdy;

use App\Entity\BaseEntity;
use App\Entity\Inwentarz\Pojazd;
use App\Entity\Strazak\Strazak;
use App\Entity\System\Jednostka;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use App\Repository\Wyjazdy\WyjazdStrazakRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WyjazdStrazakRepository::class)]
#[ORM\Table(name: "t_wyjazd_strazak")]
class WyjazdStrazak extends BaseEntity
{
    use tWyjazd;
    use tMetadata;
    use tUserMeta;
    use tWyjazdRel;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    #[ORM\ManyToOne]
    private ?Strazak $strazak = null;

    #[ORM\ManyToOne(inversedBy: 'strazacy')]
    private ?Wyjazd $wyjazd = null;

    #[ORM\ManyToOne(inversedBy: 'strazacy')]
    private ?WyjazdPojazd $wyjazd_pojazd = null;

    /*
        1 - dowodca
        2 - kierowca
        3 - ratownik
    */
    #[ORM\Column(nullable: true)]
    private ?int $funkcja = null;

    protected function getClass() { return self::class;  }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        $res['strazak'] = $this->strazak?->shortInfoArray() ?? [];
        return $res;
    }

    public static function create(array $p): WyjazdStrazak {
        $item = new WyjazdStrazak();
        $item->initDefaults();
        $item->setUserCreated($p['user']);
        $item->setStrazak($p['strazak']);
        $item->setWyjazd($p['wyjazd']);
        // $item->setPojazd($p['pojazd']);
        $item->setDateTmStart($p['date_tm_start']);
        $item->setDateTmEnd($p['date_tm_end']);
        return $item;
    }

    public function getStrazak(): ?Strazak
    {
        return $this->strazak;
    }

    public function setStrazak(?Strazak $strazak): static
    {
        $this->strazak = $strazak;

        return $this;
    }

    public function getWyjazd(): ?Wyjazd
    {
        return $this->wyjazd;
    }

    public function setWyjazd(?Wyjazd $wyjazd): static
    {
        $this->wyjazd = $wyjazd;

        return $this;
    }

    public function getFunkcja(): ?int
    {
        return $this->funkcja;
    }

    public function setFunkcja(?int $funkcja): static
    {
        $this->funkcja = $funkcja;

        return $this;
    }

    public function getWyjazdPojazd(): ?WyjazdPojazd
    {
        return $this->wyjazd_pojazd;
    }

    public function setWyjazdPojazd(?WyjazdPojazd $wyjazd_pojazd): static
    {
        $this->wyjazd_pojazd = $wyjazd_pojazd;

        return $this;
    }
}
