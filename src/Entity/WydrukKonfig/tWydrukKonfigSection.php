<?php 

namespace App\Entity\WydrukKonfig;

use App\Entity\System\Jednostka;
use App\Entity\tMetadata;
use App\Entity\tUserMeta;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

trait tWydrukKonfigSection  {

    use tMetadata;
    use tUserMeta;

    #[ORM\Column(length: 255)]
    private ?string $section = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $content = null;

    #[ORM\Column(nullable: true)]
    private ?int $corder = null;

    #[ORM\Column(nullable: true)]
    private ?bool $is_hidden = null;

    public function getSection(): ?string
    {
        return $this->section;
    }

    public function setSection(string $section): static
    {
        $this->section = $section;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getCorder(): ?int
    {
        return $this->corder;
    }

    public function setCorder(?int $corder): static
    {
        $this->corder = $corder;

        return $this;
    }

    public function getIsHidden(): ?bool
    {
        return $this->is_hidden;
    }

    public function setIsHidden(?bool $is_hidden): static
    {
        $this->is_hidden = $is_hidden;

        return $this;
    }

    public function czyNalezyDoJednostki(Jednostka $jednostka): bool {
        return $this->konfig->czyNalezyDoJednostki($jednostka);
    }

}