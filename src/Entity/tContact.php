<?php 

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

trait tContact  {

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Email(message: 'Podano niepoprawny adres e-mail')]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_tel = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $nr_tel2 = null;

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getNrTel(): ?string
    {
        return $this->nr_tel;
    }

    public function setNrTel(?string $nr_tel): static
    {
        $this->nr_tel = $nr_tel;

        return $this;
    }

    public function getNrTel2(): ?string
    {
        return $this->nr_tel2;
    }

    public function setNrTel2(?string $nr_tel2): static
    {
        $this->nr_tel2 = $nr_tel2;

        return $this;
    }


}