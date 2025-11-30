<?php

namespace App\Entity\System;

use App\Entity\BaseEntity;
use App\Entity\Strazak\Strazak;
use App\Repository\System\SettingsRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: SettingsRepository::class)]
#[Table('t_settings')]
class Settings extends BaseEntity
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;
    
    #[ORM\Column(length: 255)]
    private ?string $ident = null;

    #[ORM\Column(length: 1024)]
    private ?string $value = null;

    #[ORM\ManyToOne(inversedBy: 'settings')]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'settings')]
    private ?Jednostka $jednostka = null;

    #[ORM\ManyToOne(inversedBy: 'settings')]
    private ?Strazak $strazak = null;

    protected function getClass() { return Settings::class; }

    public function getIdent(): ?string
    {
        return $this->ident;
    }

    public function setIdent(string $ident): static
    {
        $this->ident = $ident;

        return $this;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(string $value): static
    {
        $this->value = $value;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getJednostka(): ?Jednostka
    {
        return $this->jednostka;
    }

    public function setJednostka(?Jednostka $jednostka): static
    {
        $this->jednostka = $jednostka;

        return $this;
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
}
