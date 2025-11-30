<?php 

namespace App\Entity;

use App\Util\ApiNoCreateUpdate;
use App\Util\ApiNoOp;
use App\Util\ApiShow;
use Doctrine\ORM\Mapping as ORM;

trait tAttachment  {

    use tMetadata;
    use tUserMeta;

    //fizyczna nazwa pliku
    #[ORM\Column(length: 255)]
    #[ApiNoOp]
    private ?string $filename = null;

    //rozszerzenie pliku 
    #[ORM\Column(length: 255, nullable: true)]
    #[ApiNoCreateUpdate]
    private ?string $ext = null;

    //nazwa wyswietlana u uzytkownika (mozna ja edytowac)
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $name = null;

    /*
        type = 0 - dowolny załącznik; 
        type > 0 - załącznik specyficzny, opisany w konkretnym modelu
        np: type = 1 - zdjecie glowne 
        type = 2 zalacznik - galeria zdjec 
        type = 3 - pozostałe zalaczniki - dokumenty
    */
    #[ORM\Column(nullable: true)]
    private ?int $type = null;

    /*
        status = 0 - załącznik do usuniecia przez cron 
        status = 1 - załącznik w trakcie uploadu
        status = 2 - załącznik gotowy do pobrania
    */
    #[ORM\Column(nullable: true)]
    #[ApiNoOp]
    private ?int $status = null;

    #[ORM\Column(nullable: true)]
    #[ApiNoCreateUpdate]
    private ?float $size = null; //rozmiar w KB

    #[ORM\Column(length: 255, nullable: true)]
    #[ApiNoOp]
    private ?string $hash = null;

    #[ApiShow]
    private ?string $url = null;


    public function getFilename(): ?string
    {
        return $this->filename;
    }

    public function setFilename(string $filename): static
    {
        $this->filename = $filename;

        return $this;
    }

    public function getExt(): ?string
    {
        return $this->ext;
    }

    public function setExt(?string $ext): static
    {
        $this->ext = $ext;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(?int $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(?int $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getSize(): ?float
    {
        return $this->size;
    }

    public function setSize(?float $size): static
    {
        $this->size = $size;

        return $this;
    }

    public function getHash(): ?string
    {
        return $this->hash;
    }

    public function setHash(?string $hash): static
    {
        $this->hash = $hash;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): static
    {
        $this->url = $url;

        return $this;
    }
}