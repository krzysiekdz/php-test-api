<?php

namespace App\Entity\WydrukKonfig;

use App\Entity\tStd;
use App\Entity\BaseEntity;
use App\Repository\WydrukKonfig\SzkolenieSkierowanieKonfigRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: SzkolenieSkierowanieKonfigRepository::class)]
#[Table(name: "t_szkolenie_skierowanie_konfig")]
class SzkolenieSkierowanieKonfig extends BaseEntity
{
    use tWydrukKonfig;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;

    //rule_id // można dodać regułę, dla której ma obowiazywac specyficzny konfig; czyli sprawdzic czy dla danego dokumentu istnieje dla tej jednostki pasująca reguła i jesli tak, czy istnieje konfig z taka regula

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $title = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $table_title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $oswiadczenie = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $oswiadczenie_title = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $klauzula_title = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $kierowany_title = null;

    #[ORM\OneToMany(mappedBy: 'konfig', targetEntity: SzkolenieSkierowanieKonfigSection::class)]
    #[ORM\OrderBy([ 'section'=> 'ASC', 'corder' => 'ASC'])]
    private Collection $sections;

    #[ORM\Column(nullable: true)]
    private ?bool $is_hidden_date = null;

    public function __construct()
    {
        $this->sections = new ArrayCollection();
    }

    protected function getClass() { return self::class;  }

    public function asArray(bool $full = false): array {
        $res = parent::asArray($full);
        // $res['sections'] = [];
        // foreach( $this->getSectionsBy('kierowany') as $section ) {
        //     $res['sections'][] = $section->asArray($full);
        // }
        return $res;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getTableTitle(): ?string
    {
        return $this->table_title;
    }

    public function setTableTitle(?string $table_title): static
    {
        $this->table_title = $table_title;

        return $this;
    }

    public function getOswiadczenie(): ?string
    {
        return $this->oswiadczenie;
    }

    public function setOswiadczenie(?string $oswiadczenie): static
    {
        $this->oswiadczenie = $oswiadczenie;

        return $this;
    }

    public function getOswiadczenieTitle(): ?string
    {
        return $this->oswiadczenie_title;
    }

    public function setOswiadczenieTitle(?string $oswiadczenie_title): static
    {
        $this->oswiadczenie_title = $oswiadczenie_title;

        return $this;
    }

    public function getKlauzulaTitle(): ?string
    {
        return $this->klauzula_title;
    }

    public function setKlauzulaTitle(?string $klauzula_title): static
    {
        $this->klauzula_title = $klauzula_title;

        return $this;
    }

    public function getKierowanyTitle(): ?string
    {
        return $this->kierowany_title;
    }

    public function setKierowanyTitle(?string $kierowany_title): static
    {
        $this->kierowany_title = $kierowany_title;

        return $this;
    }

    public function getIsHiddenDate(): ?bool
    {
        return $this->is_hidden_date;
    }

    public function setIsHiddenDate(?bool $is_hidden_date): static
    {
        $this->is_hidden_date = $is_hidden_date;

        return $this;
    }


    /**
     * @return Collection<int, SzkolenieSkierowanieKonfigSection>
     */
    public function getSections(): Collection
    {
        return $this->sections;
    }

    public function addSection(SzkolenieSkierowanieKonfigSection $section): static
    {
        if (!$this->sections->contains($section)) {
            $this->sections->add($section);
            $section->setKonfig($this);
        }

        return $this;
    }

    public function removeSection(SzkolenieSkierowanieKonfigSection $section): static
    {
        if ($this->sections->removeElement($section)) {
            // set the owning side to null (unless already changed)
            if ($section->getKonfig() === $this) {
                $section->setKonfig(null);
            }
        }

        return $this;
    }
}
