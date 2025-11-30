<?php

namespace App\Entity\System;

use App\Entity\BaseEntity;
use App\Repository\System\DictRepository;
use App\Util\ApiNoList;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: DictRepository::class)]
#[Table(name: 't_dict')]
class Dict extends BaseEntity
{

    /*
        1 - wykształcenie, 
        2 - stopnie strażackie, 
        3 - badania, 
        4 - przeszkolenia, 
        5 - funkcje zarzad, 
        6 - funkcje komisja rew.
        7 - prawo jazdy
        8 - paliwo:rodzaje
        9 - sprzet:kategorie
        10 - jednostki miary
        11 - rodzaj wyjazdu
        12 - rodzaj zawodów
        13 - typ dokumentu
        14 - typ składki
        15 - formy platnosci
    */
    // public static $types = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];
    
    #[ORM\Column]
    #[ApiNoList]
    private ?int $type = null;

    #[ORM\Column(length: 255)]
    private ?string $nazwa = null;

    #[ORM\Column(length: 255, unique: true)]
    #[ORM\Id]
    private ?string $ident = null;

    #[ORM\Column]
    private ?int $corder = 0;

    public static function create(string $nazwa, int $type, string $ident, int $order = 0): Dict {
        $d = new Dict();
        $d->setType( $type );
        $d->setNazwa( $nazwa );
        $d->setIdent( $ident );
        $d->setOrder( $order );
        return $d;
    }

    public function shortInfoArray(): array {
        $res = [];
        $res['nazwa'] = $this->nazwa;
        $res['ident'] = $this->ident;
        return $res;
    }

    protected function getClass() { return Dict::class; }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(int $type): static
    {
        // if( !in_array($type, self::$types)) {
        //     $type = self::$types[0];
        // }
        $this->type = $type;

        return $this;
    }

    public function getNazwa(): ?string
    {
        return $this->nazwa;
    }

    public function setNazwa(string $nazwa): static
    {
        $this->nazwa = $nazwa;

        return $this;
    }

    public function getIdent(): ?string
    {
        return $this->ident;
    }

    public function setIdent(string $ident): static
    {
        $this->ident = $ident;

        return $this;
    }

    public function getOrder(): ?int
    {
        return $this->corder;
    }

    public function setOrder(int $v): static
    {
        $this->corder = $v;
        return $this;
    }
}
