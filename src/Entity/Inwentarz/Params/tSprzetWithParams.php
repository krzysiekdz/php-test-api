<?php 

namespace App\Entity\Inwentarz\Params;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use function App\Util\asArray;

trait tSprzetWithParams {

    #[ORM\OneToMany(mappedBy: 'sprzet', targetEntity: SprzetParamsFloat::class, orphanRemoval: true, cascade: ['remove', 'persist' ],)]
    public Collection $pfloat;

    #[ORM\OneToMany(mappedBy: 'sprzet', targetEntity: SprzetParamsString::class, orphanRemoval: true, cascade: ['remove', 'persist'],)]
    public Collection $pstr;

    #[ORM\OneToMany(mappedBy: 'sprzet', targetEntity: SprzetParamsInt::class, orphanRemoval: true, cascade: ['remove', 'persist'],)]
    public Collection $pint;

    #[ORM\OneToMany(mappedBy: 'sprzet', targetEntity: SprzetKategorie::class, orphanRemoval: true, cascade: ['remove', 'persist'],)]
    public Collection $kategorie;

    public array $params = [];

    public function initParams() {
        $this->pfloat = new ArrayCollection();
        $this->pstr = new ArrayCollection();
        $this->pint = new ArrayCollection();
        $this->kategorie = new ArrayCollection();
    }

    public function paramsAsArray(&$data): array
    {
        // $data['pfloat'] = $this->pfloat->map(fn(SprzetParamsFloat $p) => $p->asArray())->toArray();
        // $data['pstr'] = $this->pstr->map(fn(SprzetParamsString $p) => $p->asArray())->toArray();
        // $data['pint'] = $this->pint->map(fn(SprzetParamsInt $p) => $p->asArray())->toArray();
        $data['kategorie'] = $this->kategorie->map(fn(SprzetKategorie $k) => $k->asArray())->toArray();
        $data['params'] = $this->params;
        return $data;
    }

    
    public function getPfloat(): Collection
    {
        return $this->pfloat;
    }

    public function addPfloat(SprzetParamsFloat $p): static
    {
        if (!$this->pfloat->contains($p)) {
            $this->pfloat->add($p);
            $p->setSprzet($this);
        }

        return $this;
    }

    public function removePfloat(SprzetParamsFloat $p): static
    {
        if ($this->pfloat->removeElement($p)) {
            // set the owning side to null (unless already changed)
            if ($p->getSprzet() === $this) {
                $p->setSprzet(null);
            }
        }

        return $this;
    }

    public function getPstr(): Collection
    {
        return $this->pstr;
    }

    public function addPstr(SprzetParamsString $p): static
    {
        if (!$this->pstr->contains($p)) {
            $this->pstr->add($p);
            $p->setSprzet($this);
        }

        return $this;
    }

    public function removePstr(SprzetParamsString $p): static
    {
        if ($this->pstr->removeElement($p)) {
            // set the owning side to null (unless already changed)
            if ($p->getSprzet() === $this) {
                $p->setSprzet(null);
            }
        }

        return $this;
    }

    public function getPint(): Collection
    {
        return $this->pint;
    }

    public function addPint(SprzetParamsInt $p): static
    {
        if (!$this->pint->contains($p)) {
            $this->pint->add($p);
            $p->setSprzet($this);
        }

        return $this;
    }

    public function removePint(SprzetParamsInt $p): static
    {
        if ($this->pint->removeElement($p)) {
            // set the owning side to null (unless already changed)
            if ($p->getSprzet() === $this) {
                $p->setSprzet(null);
            }
        }

        return $this;
    }

    public function getKategorie(): Collection
    {
        return $this->kategorie;
    }

    public function addKategorie(SprzetKategorie $k): static
    {
        if (!$this->kategorie->contains($k)) {
            $this->kategorie->add($k);
            $k->setSprzet($this);
        }

        return $this;
    }

    public function removeKategorie(SprzetKategorie $k): static
    {
        if ($this->kategorie->removeElement($k)) {
            // set the owning side to null (unless already changed)
            if ($k->getSprzet() === $this) {
                $k->setSprzet(null);
            }
        }

        return $this;
    }
   
}