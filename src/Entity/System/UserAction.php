<?php

namespace App\Entity\System;

use App\Entity\BaseEntity;
use App\Entity\tMetadata;
use App\Repository\System\UserActionRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\ORM\Mapping\Table;

#[ORM\Entity(repositoryClass: UserActionRepository::class)]
#[Table(name: 't_user_action')]
class UserAction extends BaseEntity
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected ?int $id = null;
    
    use tMetadata;

     /*
        1 - rejestracja, 2 - odzyskiwanie hasła, 3 - zakładanie konta z zaproszenia
    */
    protected static array $types = [1, 2, 3]; 

    #[ORM\Column(length: 255)]
    private ?string $hash = null;

    #[ORM\Column]
    private ?int $type = 1;

    // #[ORM\Column]
    // private ?int $counter = 0;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    public static function create(int $type, User $user): UserAction {
        $userAction = new UserAction();
        $userAction->initDefaults();
        $userAction->setType( $type );
        $userAction->setHash( $user->getEmail() );
        $userAction->setUser( $user );
        return $userAction;
    }

    protected function getClass() { return UserAction::class; }

    public function getHash(): ?string
    {
        return $this->hash;
    }

    public function setHash(string $email): static
    {
        $this->hash =  sha1( $email . ')(*&^KSDPFOJhsdlfhp9;zmm' . time() ) ;

        return $this;
    }

    public function genXCodeHash(int $x = 6): static
    {
        // $this->hash = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->hash = '';
        for($i=0; $i<$x; $i++) {
            $this->hash .= rand(0,9);
        }
        return $this;
    }

    public function getType(): ?int
    {
        return $this->type;
    }

    public function setType(int $type): static
    {
        if(!in_array($type, self::$types)) {
            $type = self::$types[0];
        }
        $this->type = $type;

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

    // public function getCounter(): ?int
    // {
    //     return $this->counter;
    // }

    // public function setCounter(int $counter): static
    // {
    //     $this->counter = $counter;

    //     return $this;
    // }
}
