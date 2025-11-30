<?php 

namespace App\Entity;

use App\Entity\System\User;
use App\Util\ApiNoCreateUpdate;
use App\Util\ApiShow;
use App\Util\ApiShowGet;
use Doctrine\ORM\Mapping as ORM;

trait tUserMeta  {
   
    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'user_created_id', referencedColumnName: 'id')]
    #[ApiShow]
    private ?User $user_created = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'user_edited_id', referencedColumnName: 'id')]
    #[ApiShow]
    private ?User $user_edited = null;

    //pole systemowe: NULL - domyslnie - nic sie nie dzieje, 1 - nie mozna edytowac i usuwac rekordu, 100 - rekord do usuniecia
    #[ORM\Column(nullable: true)]
    #[ApiNoCreateUpdate]
    private ?int $sys_field = null; 

    public function getUserCreated(): ?User
    {
        return $this->user_created;
    }

    public function setUserCreated(?User $user_created): static
    {
        $this->user_created = $user_created;

        return $this;
    }
    
    public function userInitDefaults(?User $user_created) {
        $this->initDefaults();
        $this->setUserCreated( $user_created );
    }

    public function getUserEdited(): ?User
    {
        return $this->user_edited;
    }

    public function setUserEdited(?User $user_edited): static
    {
        $this->user_edited = $user_edited;
        
        return $this;
    }    

    public function userUpdateDefaults(?User $user_edited) {
        $this->updateDefaults();
        $this->setUserEdited( $user_edited );
    }

    public function getSysField(): ?int
    {
        return $this->sys_field;
    }

    public function setSysField(?int $sys_field): static
    {
        $this->sys_field = $sys_field;

        return $this;
    }

}